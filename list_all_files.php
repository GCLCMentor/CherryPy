<?php
include '../auth_check.php';

header('Content-Type: application/json');

// 1. Verificación de seguridad (sin cambios)
if (!isset($_SESSION['user']) || strtolower($_SESSION['user']) != 'smartinezm@gimnasioloscerezos.edu.co') {
    echo json_encode(['error' => 'Access Denied.']);
    exit;
}

$filesDir = 'python_exercises';
$allPyFiles = glob($filesDir . '/*.py');
$groupedFiles = [];

// 2. Agrupar por Curso y luego por Estudiante
foreach ($allPyFiles as $file) {
    $filename = basename($file);
    $parts = explode('_', $filename);

    if (count($parts) >= 3) {
        $courseName = $parts[0];  // La primera parte es el curso
        $studentName = $parts[1]; // La segunda parte es el estudiante

        // Crear la entrada para el curso si no existe
        if (!isset($groupedFiles[$courseName])) {
            $groupedFiles[$courseName] = [];
        }
        // Crear la entrada para el estudiante dentro del curso si no existe
        if (!isset($groupedFiles[$courseName][$studentName])) {
            $groupedFiles[$courseName][$studentName] = [];
        }

        // Añadir la información del archivo
        $groupedFiles[$courseName][$studentName][] = [
            'filename' => $filename,
            'date' => date('d/m/Y', filemtime($file))
        ];
    }
}

// 3. Ordenar todo alfabéticamente y por fecha
ksort($groupedFiles); // Ordena los cursos
foreach ($groupedFiles as &$students) {
    ksort($students); // Ordena los estudiantes dentro de cada curso
    foreach ($students as &$files) {
        // Ordena los archivos de cada estudiante por fecha (más nuevos primero)
        usort($files, function($a, $b) use ($filesDir) {
            $timeA = filemtime($filesDir . '/' . $a['filename']);
            $timeB = filemtime($filesDir . '/' . $b['filename']);
            return $timeB - $timeA;
        });
    }
}

echo json_encode($groupedFiles);
?>