<?php
include '../auth_check.php';

header('Content-Type: application/json');

// Ahora buscamos el parámetro 'filename' en lugar de 'filepath'
$filename = isset($_GET['filename']) ? basename($_GET['filename']) : null;

if (!$filename) {
    echo json_encode(['error' => 'Filename not provided.']);
    exit;
}

// Construimos la ruta en el servidor
$filePath = 'python_exercises/' . $filename;

if (file_exists($filePath)) {
    $content = file_get_contents($filePath);
    echo json_encode(['content' => $content]);
} else {
    echo json_encode(['error' => 'File not found.']);
}
?>
