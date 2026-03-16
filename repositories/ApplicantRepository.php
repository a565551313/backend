<?php

require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../models/Applicant.php';

class ApplicantRepository
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function create($applicant)
    {
        $stmt = $this->db->getConnection()->prepare('
            INSERT INTO applicants 
            (name, gender, age, education, hukou, address, phone, disability, remark, status, create_time, videos) 
            VALUES (:name, :gender, :age, :education, :hukou, :address, :phone, :disability, :remark, :status, :create_time, :videos)
        ');

        $stmt->execute([
            ':name' => $applicant->getName(),
            ':gender' => $applicant->getGender(),
            ':age' => $applicant->getAge(),
            ':education' => $applicant->getEducation(),
            ':hukou' => $applicant->getHukou(),
            ':address' => $applicant->getAddress(),
            ':phone' => $applicant->getPhone(),
            ':disability' => $applicant->getDisability(),
            ':remark' => $applicant->getRemark() ?? '',
            ':status' => $applicant->getStatus(),
            ':create_time' => date('Y-m-d H:i:s'),
            ':videos' => implode('|', $applicant->getVideos()),
        ]);

        return (int) $this->db->getConnection()->lastInsertId();
    }

    public function findAll()
    {
        $stmt = $this->db->getConnection()->query('SELECT * FROM applicants ORDER BY create_time DESC');
        
        $applicants = [];
        while ($row = $stmt->fetch()) {
            if ($row) {
                $applicants[] = Applicant::fromDbRow($row);
            }
        }

        return $applicants;
    }

    public function findById($id)
    {
        $stmt = $this->db->getConnection()->prepare('SELECT * FROM applicants WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        if ($row) {
            return Applicant::fromDbRow($row);
        }

        return null;
    }

    public function findByNameAndPhone($name, $phone)
    {
        $stmt = $this->db->getConnection()->prepare('SELECT * FROM applicants WHERE name = :name AND phone = :phone ORDER BY create_time DESC');
        $stmt->execute([':name' => $name, ':phone' => $phone]);
        
        $applicants = [];
        while ($row = $stmt->fetch()) {
            if ($row) {
                $applicants[] = Applicant::fromDbRow($row);
            }
        }

        return $applicants;
    }

    public function updateStatus($ids, $status)
    {
        if (empty($ids)) {
            return 0;
        }

        $idsStr = implode(',', array_map('intval', $ids));
        
        $stmt = $this->db->getConnection()->prepare("UPDATE applicants SET status = :status WHERE id IN ($idsStr)");
        $stmt->execute([':status' => $status]);

        return count($ids);
    }

    public function delete($ids)
    {
        if (empty($ids)) {
            return 0;
        }

        $idsStr = implode(',', array_map('intval', $ids));
        
        $stmt = $this->db->getConnection()->prepare("DELETE FROM applicants WHERE id IN ($idsStr)");
        $stmt->execute();

        return count($ids);
    }

    public function count()
    {
        $stmt = $this->db->getConnection()->query('SELECT COUNT(*) as count FROM applicants');
        $row = $stmt->fetch();
        
        return isset($row['count']) ? (int) $row['count'] : 0;
    }
}
