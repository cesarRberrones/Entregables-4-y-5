<?php
$calificaciones = [50, 80, 100, 70]; //Se crea un arreglo que tiene las calificaciones de alumnos

foreach ($calificaciones as $calificacion) { //este declara que va a recorrer todas las calificaciones que contiene el arrgelo
    if ($calificacion >= 70) { //si la calificaciones es igual o mayor a 70 aprueba sino reprobara
        echo "Nota $calificacion: Aprobado" . PHP_EOL;
    } else {
        echo "Nota $calificacion: Reprobado" . PHP_EOL;
    }
}
?>
