<?php

require_once __DIR__ . '/../models/Applicant.php';

class ApplicantService
{
    private $repository;
    private $uploadDir;

    public function __construct($repository, $uploadDir)
    {
        $this->repository = $repository;
        $this->uploadDir = $uploadDir;
    }

    public function createApplicant($data, $files)
    {
        $errors = $this->validate($data);
        
        if (!empty($errors)) {
            return [
                'code' => 1,
                'msg' => implode(', ', $errors)
            ];
        }

        $videoPaths = $this->handleFileUploads($files);
        
        $disability = $this->formatDisability(isset($data['disability']) ? $data['disability'] : '');

        $applicant = new Applicant(
            $data['name'],
            $data['gender'],
            $data['age'],
            $data['education'],
            $data['hukou'],
            $data['address'],
            $data['phone'],
            $disability,
            isset($data['remark']) ? $data['remark'] : '',
            '待面试',
            null,
            null,
            $videoPaths
        );

        $id = $this->repository->create($applicant);

        return [
            'code' => 0,
            'msg' => '提交成功',
            'data' => ['id' => $id]
        ];
    }

    public function getApplicantList()
    {
        $applicants = $this->repository->findAll();
        
        $data = array_map(function($a) { return $a->toArray(); }, $applicants);

        return [
            'code' => 0,
            'data' => $data
        ];
    }

    public function updateStatus($ids, $status)
    {
        if (empty($ids)) {
            return ['code' => 1, 'msg' => '请选择申请人'];
        }

        $allowedStatuses = ['待面试', '已通过', '未通过'];
        if (!in_array($status, $allowedStatuses)) {
            return ['code' => 1, 'msg' => '无效的状态'];
        }

        $this->repository->updateStatus($ids, $status);

        return ['code' => 0, 'msg' => '操作成功'];
    }

    public function deleteApplicants($ids)
    {
        if (empty($ids)) {
            return ['code' => 1, 'msg' => '请选择申请人'];
        }

        // 先获取所有申请人的视频路径
        foreach ($ids as $id) {
            $applicant = $this->repository->findById($id);
            if ($applicant && !empty($applicant->getVideos())) {
                foreach ($applicant->getVideos() as $videoPath) {
                    $fullPath = __DIR__ . '/../' . $videoPath;
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }

        $this->repository->delete($ids);

        return ['code' => 0, 'msg' => '删除成功'];
    }

    public function queryApplicant($name, $phone)
    {
        if (empty($name) || empty($phone)) {
            return ['code' => 1, 'msg' => '请输入姓名和手机号'];
        }

        $applicants = $this->repository->findByNameAndPhone($name, $phone);

        if (empty($applicants)) {
            return ['code' => 1, 'msg' => '未找到匹配的申请人信息'];
        }

        $data = array_map(function($a) { return $a->toArray(); }, $applicants);

        return [
            'code' => 0,
            'data' => $data
        ];
    }

    private function validate($data)
    {
        $errors = [];

        $requiredFields = ['name', 'gender', 'age', 'education', 'hukou', 'address', 'phone'];
        
        foreach ($requiredFields as $field) {
            if (empty(isset($data[$field]) ? $data[$field] : '')) {
                $errors[] = "{$field}不能为空";
            }
        }

        if (!empty($data['phone']) && !$this->isValidPhone($data['phone'])) {
            $errors[] = '手机号码格式不正确';
        }

        return $errors;
    }

    private function isValidPhone($phone)
    {
        return preg_match('/^1[3-9]\d{9}$/', $phone) === 1;
    }

    private function handleFileUploads($files)
    {
        $paths = [];

        if (empty($files['video']['name'][0])) {
            return $paths;
        }

        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }

        $total = count($files['video']['name']);
        
        for ($i = 0; $i < $total; $i++) {
            if ($files['video']['error'][$i] === UPLOAD_ERR_OK) {
                $ext = pathinfo($files['video']['name'][$i], PATHINFO_EXTENSION);
                $newName = uniqid() . '.' . $ext;
                $dest = $this->uploadDir . $newName;

                if (move_uploaded_file($files['video']['tmp_name'][$i], $dest)) {
                    $paths[] = 'upload/' . $newName;
                }
            }
        }

        return $paths;
    }

    private function formatDisability($disability)
    {
        if (empty($disability)) {
            return '';
        }

        $arr = json_decode($disability, true);
        if (!is_array($arr)) {
            return $disability;
        }

        $parts = [];
        foreach ($arr as $d) {
            if (isset($d['type']) && isset($d['level'])) {
                $parts[] = $d['type'] . '-' . $d['level'];
            }
        }
        return implode('|', $parts);
    }
}
