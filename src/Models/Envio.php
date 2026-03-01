<?php

namespace App\Models;

class Calculo
{
    // Método 1: Interés compuesto
    public function interesCompuesto($capital, $tasa, $tiempo)
    {
        return $capital * pow((1 + $tasa), $tiempo);
    }

    // Método 2: Salario neto en Colombia
    public function salarioNeto($salario)
    {
        $salud = $salario * 0.04;
        $pension = $salario * 0.04;
        $totalDeducciones = $salud + $pension;

        return $salario - $totalDeducciones;
    }
}