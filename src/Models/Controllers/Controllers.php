<?php

namespace App\Controllers;

use App\Models\Calculo;
use Dompdf\Dompdf;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;

class CalculoController
{
    private $modelo;

    public function __construct()
    {
        $this->modelo = new Calculo();
    }

    public function calcularInteres($capital, $tasa, $tiempo)
    {
        return $this->modelo->interesCompuesto($capital, $tasa, $tiempo);
    }

    public function calcularSalario($salario)
    {
        return $this->modelo->salarioNeto($salario);
    }

    public function generarPDF($contenido)
    {
        $dompdf = new Dompdf();
        $dompdf->loadHtml($contenido);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream("resultado.pdf");
    }

    public function enviarCorreo($destino, $mensaje)
    {
        $transport = Transport::fromDsn('smtp://TU_CORREO:TU_PASSWORD@smtp.gmail.com:587');
        $mailer = new Mailer($transport);

        $email = (new Email())
            ->from('TU_CORREO')
            ->to($destino)
            ->subject('Resultado del cálculo')
            ->text($mensaje);

        $mailer->send($email);
    }
}