<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/models/Applicant.php';
require_once __DIR__ . '/repositories/ApplicantRepository.php';
require_once __DIR__ . '/services/ApplicantService.php';

function setCorsHeaders()
{
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

function jsonResponse($data)
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonInput()
{
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?? [];
}

setCorsHeaders();

$db = Database::getInstance();
$repository = new ApplicantRepository($db);
$service = new ApplicantService($repository, UPLOAD_DIR);

$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    switch ($action) {
        case 'submit':
            jsonResponse($service->createApplicant($_POST, $_FILES));
            break;
        case 'list':
            jsonResponse($service->getApplicantList());
            break;
        case 'status':
            $ids = isset($_POST['ids']) ? $_POST['ids'] : (isset(getJsonInput()['ids']) ? getJsonInput()['ids'] : []);
            $status = isset($_POST['status']) ? $_POST['status'] : (isset(getJsonInput()['status']) ? getJsonInput()['status'] : '');
            jsonResponse($service->updateStatus($ids, $status));
            break;
        case 'delete':
            $ids = isset($_POST['ids']) ? $_POST['ids'] : (isset(getJsonInput()['ids']) ? getJsonInput()['ids'] : []);
            jsonResponse($service->deleteApplicants($ids));
            break;
        case 'query':
            $name = isset($_POST['name']) ? $_POST['name'] : (isset(getJsonInput()['name']) ? getJsonInput()['name'] : '');
            $phone = isset($_POST['phone']) ? $_POST['phone'] : (isset(getJsonInput()['phone']) ? getJsonInput()['phone'] : '');
            jsonResponse($service->queryApplicant($name, $phone));
            break;
        case 'file':
            $file = isset($_GET['path']) ? $_GET['path'] : '';
            $file = str_replace('../', '', $file);
            $filePath = __DIR__ . '/../' . $file;
            if (file_exists($filePath) && is_file($filePath)) {
                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                $mimeTypes = [
                    'mp4' => 'video/mp4',
                    'webm' => 'video/webm',
                    'ogg' => 'video/ogg',
                    'jpg' => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'png' => 'image/png',
                    'gif' => 'image/gif'
                ];
                $mime = $mimeTypes[$ext] ?? 'application/octet-stream';
                $fsize = filesize($filePath);
                header('Content-Type: ' . $mime);
                header('Content-Length: ' . $fsize);
                header('Accept-Ranges: bytes');
                header('Cache-Control: max-age=3600');
                readfile($filePath);
                exit;
            }
            http_response_code(404);
            echo 'File not found';
            exit;
        default:
            jsonResponse(['code' => 1, 'msg' => '无效的操作']);
    }
} catch (Exception $e) {
    http_response_code(500);
    jsonResponse(['code' => 500, 'msg' => '服务器错误: ' . $e->getMessage()]);
}
