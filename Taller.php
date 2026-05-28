<?php
// E1 
$num1= 3;
$num2= 4;
$resultado= $num1+$num2;
echo "La suma de ".$num1." y ".$num2." es: ".$resultado . "\n";

// Ejercicio 1 - Sumar dos números
$num1= 8;
$num2= 13;
echo "La suma de los numeros ingresados es: ".($num1 + $num2) . "\n";

// Ejercicio 2 - Restar, multiplicar y dividir
$resta = $num1 - $num2;
echo "La Resta es: " . $num1 . "-" . $num2 . "=" . $resta . "\n";
echo "La multiplicacion y división es: " . ($num1 * $num2) . "\n" . "y" . ($num1 / $num2) . "\n";

// Ejercicio 4 - Celsius a Fahrenheit
$celsius= 100;
$fahrenheit= ($celsius*9/5)+32;
echo "4. " . $celsius . " grados Celsius = " . $fahrenheit . " Fahrenheit \n";

// Ejercicio 5 - Área de un triángulo
$base= 10;
$altura= 6;
$area = ($base*$altura)/2;
echo "El area del triangulo es: " . $area . " \n";

// Ejercicio 6 - Par o impar
$numero= 7;
if ($numero %2 == 0) {
    echo $numero . "El numero ingresadoes par" . "\n";
} else {
    echo $numero . "El numero ingresado es impar".  "\n";
}

// Ejercicio 7 - Mayor de edad
$edad=17;
if ($edad >= 18) {
    echo "ES mayor de edad \n";
} else {
    echo "Es menor de edad \n";
}

// Ejercicio 8 - Comparar dos números
$num8=15;
$num9 = 22;
if ($num8 > $num9) {
    echo "El numero mayor es: " . $num8 . "\n";
} elseif ($num9 > $num8) {
    echo "El numero mayor es: " . $num9 . "\n";
} else {
    echo "Los numeros son iguales \n";
}

// Ejercicio 9 - Promedio de 3 notas
$nota1=3.5;
$nota2=2.8;
$nota3=4.0;
$prom=($nota1+$nota2+$nota3)/3;
if ($prom >= 3.0) {
    echo $prom . " APRUEBA"."\n";
} else {
    echo $prom . " REPRUEBA". "\n";
}

// Ejercicio 10 - Validar contraseña
$contrasena= "laura123";
$intento="laura173";
if ($intento == $contrasena) {
    echo "La contraseña es CORRECTA". "\n";
} else {
    echo "La contraseña es INCORRECTA". "\n";
}

// Ejercicio 16 - Números del 1 al 10
$i=1;
echo "Los numeros del 1 al 10: ";
for ($i=1; $i <= 10; $i++) {
    echo "$i " . "\n";
}

// Ejercicio 17 - Tabla de multiplicar
$tabla= 5;
echo "Tabla del $tabla: \n";
for ($i = 1; $i <= 10; $i++) {
    $resultado= $tabla * $i;
    echo $tabla . "x" . $i . "=" . $resultado . "\n";
}

// Ejercicio 18 - Sumar del 1 al 100
$suma=0;
for ($i=1; $i <= 100; $i++) {
    $suma=$suma+$i;
}
echo "La suma del 1 al 100=$suma \n";

// Ejercicio 19 - Pares del 1 al 50
echo "Pares del 1 al 50: ";
for ($i= 2; $i <= 50; $i= $i + 2) {
    echo "$i ";
}
echo "\n";

// Ejercicio 20 - Contador regresivo
echo "Cuenta regresiva: ";
for ($i= 10; $i >= 1; $i--) {
    echo "$i ";
}
echo "\n";

// Ejercicio 21 - Números hasta ingresar 0 (simulado)
$valores=[5, 3, 8, 0];
$i= 0;
echo "Numeros ingresados hastas el 0 \n";
while ($valores[$i] != 0) {
    echo $valores[$i] . "\n";
    $i++;
}
echo "Fin." ."\n";

// Ejercicio 22 - Números del 1 al 20 con while
echo "Numeros del 1 al 20: ";
$i= 1;
while ($i <= 20) {
    echo "$i ";
    $i++;
}
echo "\n";

// Ejercicio 23 - Sumar hasta superar 100
$suma= 0;
$num= 1;
while ($suma <= 100) {
    $suma = $suma + $num;
    $num++;
}
echo "La suma que supera 100: ".$suma ."\n";

// Ejercicio 24 - Validar contraseña con intentos
$clave= "sena123";
$intentos= ["abc", "1234", "sena123"];
$i= 0;
echo "Validando contrasena: \n";
while ($intentos[$i] != $clave) {
    echo "Intenta Denuevo: Numero de intento: ". " \n";
    $i++;
}
echo "La contrasena es correcta: " . " \n";

// Ejercicio 25 - Contar mayores a 10
$numeros= [3, 15, 7, 22, 11, 4, 18];
$contador= 0;
$i= 0;
while ($i < count($numeros)) {
    if ($numeros[$i] >10) {
        $contador++;
    }
}
echo "El numero de elementos mayores a 10 es: ". $contador ."\n";

// Ejercicio 26 - Arreglo de 5 nombres
$nombres= ["Laura", "Pepe", "JotaH", "LuisMiguel", "Shakira"];
    echo $nombres. "\n";

// Ejercicio 27 - Recorrer con foreach
foreach ($nombres as $nombre) {
    echo "Hola".$nombre ."\n";
}

// Ejercicio 28 - Buscar elemento
$lista= ["Rojo", "Morado", "Azul", "Dorado"];
$elemento="Azul";
$encontrado=false;
foreach ($lista as $color) {
    if ($color == $elemento) {
        $encontrado = true;
        break;
    }
}

if ($encontrado) {
    echo "El elemento ".$elemento . " fue encontrado en el arreglo." ."\n";
} else {
    echo "El elemento " .$elemento. " no fue encontrado en el arreglo.". "\n";
}

// Ejercicio 29 - Promedio de números
$notas=[4.5, 3.2, 5.0, 2.8, 4.1];
$suma= $notas[0]+$notas[1]+$notas[2]+$notas[3]+$notas[4];
$promedio=$suma/strlen($notas);
echo "El promedio del arreglo es: ".$promedio ."\n";

// Ejercicio 30 - Ordenar números
$lista=[42, 7, 19, 3, 55];
sort($lista); 
foreach ($lista as $n) {
    echo $n. "este es el numero ordenado.";
};