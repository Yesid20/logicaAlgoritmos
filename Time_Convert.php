<?php

/*
Función StringChallenge (num) recibe parámetro y devuelve cantidad de horas y minutos a los que se convierte. Separe horas
y minutos con dos puntos 

ejemplo;: 63, 1:3.
*/

function strChallenge($num)
{

    $hours = intdiv($num, 60);
    $minutes = $num % 60;
    $num = sprintf("%d:%02d", $hours, $minutes);
    return $num
}
