<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// 检查请求方法
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '只允许POST请求']);
    exit;
}

// 获取POST数据
$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['content']) || empty($data['content'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '内容不能为空']);
    exit;
}

// 设置保存路径
$saveDir = __DIR__;
$fileName = 'test.txt';

// 创建文件路径
$filePath = $saveDir . DIRECTORY_SEPARATOR . $fileName;

try {
    // 写入文件（追加模式）
    if (file_put_contents($filePath, $data['content'], FILE_APPEND | LOCK_EX) !== false) {
        echo json_encode([
            'success' => true,
            'message' => '反馈保存成功',
            'path' => $filePath
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => '文件写入失败']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '保存失败: ' . $e->getMessage()]);
}
?>