<?php 

/**
 * La función QuestionsMarks( str ) recibe como parámetro la cadena str , que contendrá números de un dígito, letras y signos de interrogación, y comprueba si hay exactamente 3 signos de interrogación entre cada par de números que sumen 10. Si es así, el programa debe devolver la cadena true ; de ​​lo contrario, debe devolver la cadena false . 
 * Si no hay ningún par de números que sumen 10 en la cadena, el programa también debe devolver false
* Por ejemplo: si str es "arrb6???4xxbl5???eee5", el programa debe devolver true porque hay exactamente 3 signos de interrogación entre 6 y 4, y 3 signos de interrogación entre 5 y 5 al final de la cadena.
 * 
 * 
 */

function QuestionsMarks($str) {

  $clear = preg_replace('/[^0-9?]/', '', $str);

  preg_match_all('/(?=([0-9])(\?*)([0-9]))/', $clear, $matches, PREG_SET_ORDER);

  $foundPair = false;

  foreach ($matches as $match){
      $num1 = (int)$match[1];
      $qMarks = $match[2];
      $num2 = (int)$match[3];

       if ($num1 + $num2 === 10){
        if (strlen($qMarks) !== 3) return "false";
        $foundPair = true;
       }
  }
  $str = $foundPair ? "true" : "false";

  return $str;

}
   
// keep this function call here  
echo QuestionsMarks(fgets(fopen('php://stdin', 'r')));  

?>