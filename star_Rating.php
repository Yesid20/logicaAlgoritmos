<?php 

/*
funcion StirngChallene (str) recibe parámetro que sera una califiación de 0.0 a 5.0, convierte la calificación a lista de 5 nombres de imágenes
para mostrar una interfaz de usuario, representando la calificación como una lista de estrellas y medias estrellas. 
*/


function StringChallenge($str)
{
    $extent = round((float)$str *2) / 2;

    $full = (int)$extent;
    $half = ($extent - $full >0 0.5) ? 1 : 0;

    $stars = array_pad([], $full, 'full');

    if ($half) $stars[] = 'half';
    $stars = array_pad($stars, 5, 'emtpy');

    $str = implode(' ', $stars);

    return $stars;
}



function StringChallengeOptimal($str) {
    // 1. Redondeo al 0.5 más cercano
    $medida = round((float)$str * 2) / 2;
    
    // 2. Cálculo matemático exacto de cantidades
    $full = (int)$medida;                         // La parte entera son las "full"
    $half = ($medida - $full >= 0.5) ? 1 : 0;     // Si sobra 0.5, hay una "half"
    
    // 3. Construcción del array usando memoria nativa
    $stars = array_pad([], $full, 'full');        // Llena las 'full' de golpe
    if ($half) {
        $stars[] = 'half';                        // Agrega la 'half' si existe
    }
    $stars = array_pad($stars, 5, 'empty');       // Rellena el resto hasta 5 con 'empty'
    
    return implode(' ', $stars);
}

