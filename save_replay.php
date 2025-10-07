<?php
include '../auth_check.php';

// Directorio donde se guardarán los archivos de replay
// Asegúrate de que esta ruta es correcta según tu estructura
$replayDir = 'python_exercises/replays';

// Crear el directorio si no existe y tiene los permisos adecuados
if (!file_exists($replayDir)) {
    if (!mkdir($replayDir, 0775, true)) {
        http_response_code(500);
        die("Error: Cannot create replay directory.");
    }
}

// Obtener el nombre del archivo y el contenido del POST
$filename = isset($_POST['filename']) ? basename($_POST['filename']) : null;
$data = isset($_POST['data']) ? $_POST['data'] : null;

// Validar que tenemos todo lo necesario
if ($filename && $data) {
    // Medida de seguridad para evitar ataques de 'directory traversal'
    if (strpos($filename, '..') !== false) {
        http_response_code(400);
        die('Invalid filename.');
    }

    $filePath = $replayDir . '/' . $filename;

    // Guardar los datos en el archivo
    if (file_put_contents($filePath, $data) !== false) {
        echo "Replay saved successfully to " . htmlspecialchars($filename);
    } else {
        http_response_code(500);
        echo "Error: Could not write to replay file. Check permissions.";
    }
} else {
    http_response_code(400);
    echo "Error: Filename or data not provided.";
}
?>