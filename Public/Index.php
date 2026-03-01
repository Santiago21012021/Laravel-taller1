<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\CalculoController;

$controller = new CalculoController();
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["capital"])) {
        $resultado = $controller->calcularInteres(
            $_POST["capital"],
            $_POST["tasa"],
            $_POST["tiempo"]
        );
    }

    if (isset($_POST["salario"])) {
        $resultado = $controller->calcularSalario($_POST["salario"]);
    }

    if (isset($_POST["pdf"])) {
        $html = "<h1>Resultado</h1><p>$resultado</p>";
        $controller->generarPDF($html);
        exit;
    }

    if (isset($_POST["correo"])) {
        $controller->enviarCorreo($_POST["correo"], "El resultado es: $resultado");
        $resultado = "Correo enviado correctamente";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Proyecto MVC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card p-4 shadow">
        <h2 class="mb-4">Calculadora Financiera</h2>

        <form method="POST">
            <div class="mb-3">
                <label>Capital</label>
                <input type="number" name="capital" class="form-control">
            </div>

            <div class="mb-3">
                <label>Tasa (ej 0.05)</label>
                <input type="number" step="0.01" name="tasa" class="form-control">
            </div>

            <div class="mb-3">
                <label>Tiempo</label>
                <input type="number" name="tiempo" class="form-control">
            </div>

            <button class="btn btn-primary">Calcular Interés</button>
        </form>

        <hr>

        <form method="POST">
            <div class="mb-3">
                <label>Salario</label>
                <input type="number" name="salario" class="form-control">
            </div>
            <button class="btn btn-success">Calcular Salario Neto</button>
        </form>

        <hr>

        <form method="POST">
            <input type="hidden" name="pdf" value="1">
            <button class="btn btn-danger">Generar PDF</button>
        </form>

        <form method="POST">
            <div class="mb-3 mt-3">
                <label>Enviar resultado por correo</label>
                <input type="email" name="correo" class="form-control">
            </div>
            <button class="btn btn-warning">Enviar Correo</button>
        </form>

        <h4 class="mt-4">Resultado:</h4>
        <p><?php echo $resultado; ?></p>
    </div>
</div>

</body>
</html>