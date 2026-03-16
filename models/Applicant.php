<?php

class Applicant
{
    private $id;
    private $name;
    private $gender;
    private $age;
    private $education;
    private $hukou;
    private $address;
    private $phone;
    private $disability;
    private $remark;
    private $status;
    private $createTime;
    private $videos;

    public function __construct(
        $name,
        $gender,
        $age,
        $education,
        $hukou,
        $address,
        $phone,
        $disability = null,
        $remark = null,
        $status = '待面试',
        $id = null,
        $createTime = null,
        $videos = []
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->gender = $gender;
        $this->age = $age;
        $this->education = $education;
        $this->hukou = $hukou;
        $this->address = $address;
        $this->phone = $phone;
        $this->disability = $disability;
        $this->remark = $remark;
        $this->status = $status;
        $this->createTime = $createTime;
        $this->videos = $videos;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getGender()
    {
        return $this->gender;
    }

    public function getAge()
    {
        return $this->age;
    }

    public function getEducation()
    {
        return $this->education;
    }

    public function getHukou()
    {
        return $this->hukou;
    }

    public function getAddress()
    {
        return $this->address;
    }

    public function getPhone()
    {
        return $this->phone;
    }

    public function getDisability()
    {
        return $this->disability;
    }

    public function getRemark()
    {
        return $this->remark;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function setStatus($status)
    {
        $this->status = $status;
    }

    public function getCreateTime()
    {
        return $this->createTime;
    }

    public function getVideos()
    {
        return $this->videos;
    }

    public function toArray()
    {
        $videoData = [];
        if (!empty($this->videos)) {
            foreach ($this->videos as $videoPath) {
                $fullPath = __DIR__ . '/../' . $videoPath;
                $size = 0;
                if (file_exists($fullPath)) {
                    $size = filesize($fullPath);
                }
                $videoData[] = [
                    'path' => $videoPath,
                    'size' => $size
                ];
            }
        }
        
        return [
            'id' => $this->id,
            'name' => $this->name,
            'gender' => $this->gender,
            'age' => $this->age,
            'education' => $this->education,
            'hukou' => $this->hukou,
            'address' => $this->address,
            'phone' => $this->phone,
            'disability' => $this->disability,
            'remark' => $this->remark,
            'status' => $this->status,
            'create_time' => $this->createTime,
            'videos' => $videoData,
        ];
    }

    public static function fromDbRow($row)
    {
        $videos = [];
        if (!empty($row['videos'])) {
            $videos = explode('|', $row['videos']);
        }

        return new self(
            $row['name'],
            $row['gender'],
            $row['age'],
            $row['education'],
            $row['hukou'],
            $row['address'],
            $row['phone'],
            isset($row['disability']) ? $row['disability'] : null,
            isset($row['remark']) ? $row['remark'] : null,
            isset($row['status']) ? $row['status'] : '待面试',
            isset($row['id']) ? (int)$row['id'] : 0,
            isset($row['create_time']) ? $row['create_time'] : null,
            $videos
        );
    }
}
