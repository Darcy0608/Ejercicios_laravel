<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OperacionesController extends Controller
{
    public function sumar($num1, $num2)
    {
        return $num1 + $num2;
    }



    public function restar($num1, $num2)
    {
        return $num1 - $num2;
    }



    public function multiplicar($num1, $num2)
    {
        return $num1 * $num2;
    }



    public function dividir($num1, $num2)
    {
        if ($num2 != 0) {
            return $num1 / $num2;
        } else {
            return "Error: División por cero";
        }
    }



    public function areaCuadrado($lado)
    {
        return pow($lado, 2);
    }
    


    public function areaRectangulo($base, $altura)
    {
        return $base * $altura;
    }



    public function areaTriangulo($base, $altura)
    {
        return ($base * $altura)/2;
    }


    public function areaParalelogramo($base, $altura)
    {
        return $base * $altura;
    }



    public function areaCirculo($radio)
    {
        return pi() * pow($radio, 2);
    }



    public function areaTrapecio($baseMayor, $baseMenor, $altura)
    {
        return (($baseMayor + $baseMenor) / 2) * $altura;
    }
}
