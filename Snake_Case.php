<?php 

/*
Función que recibe argumento debe recibir el parámetro y devolverlo en formato snake_case, donde cada palabra está enminuscula y separada de las palabras 
adyacentes por un guion_bajo. La cadena solo contendra letras y una combinación de caracteres de puntuación delimitadores que separan cada palabra. 

^ comando tecla option(izquierdo) + abrir llave ó corchete = ^
*/


function StringChallenge($str)
{
    $str = strtolower($str);
    $str = preg_replace("/[^a-z0-9]+/", "_", $str);
    $str = trim($str, "_");
    return $str;
}

function StringChallenge($str)
{
    $str = strtolower($str);
    $clear = " ";
    
    for ($i = 0; $i < strlen ($str); $i++){
        $ch = $str[i];
        if (ctype_alnum($ch)) ? $clear .= $ch : $clen .= " "; 
    }

    $words = array_filter(explode(" ", $clean));
    $str = implode("_", $words);
    return $str;
}

$str = preg_replace("/[^a-z0-9]+/")