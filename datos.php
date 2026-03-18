<?php
$numero1 = $_POST["numero1"];
$numero2 = $_POST["numero2"];

if($suma = $_POST["1"] == 1){
  $resultado = $numero1 + $numero2;
  echo "suma: " .$resultado;  
}
else if($resta = $_POST["1"] == 2){
  $resultado = $numero1 - $numero2;
  echo "resta: ".$resultado;  
  }
else if($multiplicacion = $_POST["1"] == 3){
  $resultado = $numero1 * $numero2;
  echo "multiplicacion: ".$resultado;  
  }
else if($division = $_POST["1"] == 4){
    if($numero2 == 0){
        echo "no se puede ejcutar";
    }else{
        $resultado = $numero1 / $numero2;
        echo "division: ".$resultado;
    }
  
  }else{
    echo "digite un numero";
  }
?>