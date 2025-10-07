<?php
include '../auth_check.php';

header('Content-Type: application/json');

$filename = isset($_GET['filename']) ? basename($_GET['filename']) : null;

if (!$filename) {
    http_response_code(400);
    echo json_encode(['error' => 'Filename not provided.']);
    exit;
}

// --- LÓGICA DE PERMISOS UNIFICADA Y CORREGIDA ---
$isTeacher = (isset($_SESSION['user']) && strtolower($_SESSION['user']) == 'smartinezm@gimnasioloscerezos.edu.co');
$isStudent = isset($_SESSION['name']);
$userName = $isStudent ? $_SESSION['name'] : '';
// Limpiamos el nombre de usuario para que coincida con el formato del archivo (ej. "Juan Perez" -> "Juan-Perez")
$cleanUserName = preg_replace('/\s+/', '-', $userName);

// Un docente puede ver todo. Un estudiante solo puede ver archivos que contengan su nombre.
$canView = false;
if ($isTeacher) {
    $canView = true;
} elseif ($isStudent && strpos($filename, $cleanUserName) !== false) {
    $canView = true;
}

if (!$canView) {
    http_response_code(403);
    echo json_encode(['error' => 'Access Denied. You do not have permission to view this replay.']);
    exit;
}

// El resto de la lógica para encontrar y devolver el archivo
$filePath = 'python_exercises/replays/' . $filename;

if (file_exists($filePath) && filesize($filePath) > 0) {
    readfile($filePath);
} else {
    // Si el archivo de replay no existe o está vacío, devolvemos un array vacío.
    // Esto es CLAVE para que se pueda iniciar una nueva grabación.
    echo json_encode([]);
}
?>