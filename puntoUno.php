<?php

$estudiantes = [
    ["nombre" => "Ana", "nota" => 85, "carrera" => "Sistemas"],
    ["nombre" => "Juan", "nota" => 92, "carrera" => "Sistemas"],
    ["nombre" => "Luis", "nota" => 70, "carrera" => "Derecho"],
    ["nombre" => "Marta", "nota" => 60, "carrera" => "Derecho"],
    ["nombre" => "Pedro", "nota" => 88, "carrera" => "Medicina"],
    ["nombre" => "Sofía", "nota" => 75, "carrera" => "Medicina"],
];

// --- PARTE A: Calcular promedios por carrera ---
$acumulados = [];

foreach ($estudiantes as $e) {
    $carrera = $e['carrera'];
    if (!isset($acumulados[$carrera])) {
        $acumulados[$carrera] = ['suma' => 0, 'conteo' => 0];
    }
    $acumulados[$carrera]['suma'] += $e['nota'];
    $acumulados[$carrera]['conteo']++;
}

$promedios = [];
foreach ($acumulados as $carrera => $datos) {
    $promedios[$carrera] = $datos['suma'] / $datos['conteo'];
}

echo "### Promedios por carrera:\n";
print_r($promedios);

// --- PARTE B: Carrera con mayor dificultad (menor promedio) ---
// asort ordena de menor a mayor manteniendo las llaves
asort($promedios); 
$peorCarrera = array_key_first($promedios);
$peorPromedio = $promedios[$peorCarrera];

echo "\n### Carrera con mayor dificultad académica:\n";
echo "$peorCarrera (Promedio: $peorPromedio)\n";

// --- PARTE C: Estudiantes por encima del promedio de su carrera ---
echo "\n### Estudiantes destacados (sobre el promedio de su carrera):\n";
foreach ($estudiantes as $e) {
    if ($e['nota'] > $promedios[$e['carrera']]) {
        echo "- {$e['nombre']} ({$e['carrera']}): {$e['nota']}\n";
    }
}