<?php

$envios = [
    ["id" => "E01", "ciudad" => "Bogotá", "transportista" => "Carlos", "peso" => 10, "costo_kilo" => 5, "estado" => "Entregado"],
    ["id" => "E02", "ciudad" => "Medellín", "transportista" => "Ana", "peso" => 20, "costo_kilo" => 4, "estado" => "Entregado"],
    ["id" => "E03", "ciudad" => "Bogotá", "transportista" => "Carlos", "peso" => 15, "costo_kilo" => 5, "estado" => "Entregado"],
    ["id" => "E04", "ciudad" => "Cali", "transportista" => "Ana", "peso" => 30, "costo_kilo" => 3, "estado" => "En ruta"],
    ["id" => "E05", "ciudad" => "Medellín", "transportista" => "Luis", "peso" => 5, "costo_kilo" => 6, "estado" => "Cancelado"],
    ["id" => "E06", "ciudad" => "Cali", "transportista" => "Carlos", "peso" => 25, "costo_kilo" => 3, "estado" => "Entregado"],
];

// Variables para los cálculos
$costoTotalEntregados = 0;
$pesosPorCiudad = [];
$entregasPorTransportista = [];

foreach ($envios as $envio) {
    // 1. Costo total de envíos "Entregado"
    if ($envio['estado'] === "Entregado") {
        $costoTotalEntregados += ($envio['peso'] * $envio['costo_kilo']);
        
        // 3. Conteo de entregas exitosas por transportista
        $t = $envio['transportista'];
        $entregasPorTransportista[$t] = ($entregasPorTransportista[$t] ?? 0) + 1;
    }

    // 2. Acumular peso por ciudad (independiente del estado, según el enunciado)
    $c = $envio['ciudad'];
    $pesosPorCiudad[$c] = ($pesosPorCiudad[$c] ?? 0) + $envio['peso'];
}

// --- Resultados ---

// Ciudad con mayor peso
arsort($pesosPorCiudad);
$ciudadMasPesada = array_key_first($pesosPorCiudad);

// Transportista con más entregas exitosas
arsort($entregasPorTransportista);
$mejorTransportista = array_key_first($entregasPorTransportista);

echo "## Reporte de Logística\n\n";
echo "1. **Costo total de envíos entregados:** $" . number_format($costoTotalEntregados, 2) . "\n";
echo "2. **Ciudad con mayor peso recibido:** $ciudadMasPesada (" . $pesosPorCiudad[$ciudadMasPesada] . " kg)\n";
echo "3. **Transportista con más entregas exitosas:** $mejorTransportista (" . $entregasPorTransportista[$mejorTransportista] . " entregas)\n";