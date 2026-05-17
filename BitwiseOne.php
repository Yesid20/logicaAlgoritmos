<?php 

/*

Funcion ArrayChallenge(strArr) recibe array de cadenas almacenado en strArr, que contendra unicamente dos cadenas de igual longitud que representa
números binarios y devuelve una cadena binaria final que haya realizado la operación OR bit a bit en ambas cadenas. 

*/

//solución 1 

function arrayFunction ($strArr)
{
    $lenght = strlen($strArr[0]);

    $num1 = bindec($strArr[0]);
    $num2 = bindec($strArr[1]);

    $result = $num1 | $num2;

    $strArr = str_pad(decbin($reuslt), $$length, '0', STR_PAD_LEFT);

    return $strArr;
}

//Solución Corta 
/**
 * Cuando las dos variables son ESTRICTAMENTE cadenas de texto (string), no las convierte a números 
 * El motor de PHP que está escrito en C compara los caracteres por posición basandose en valores binarios de la tabla ASCII,
 * Deben si o si ser cadenas de texto y tener el mismo tamaño para que funciuone 
 */

function arrayFunction ($strArr)
{
    $strArr = $strArr[0] | $strArr[1];

    return $strArr;
}