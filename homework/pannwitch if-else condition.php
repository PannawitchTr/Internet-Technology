<?php
$a = 7;
$b = 10;
$c = 2;
$d = 4;
$e = 1;

$age = ($a * $c) + $b - ($d / $e);  
/*
$added      = $age + $fixed;
$subtracted = $age - $fixed;
$multiplied = $age * $fixed;
$divided    = ($fixed != 0) ? ($age / $fixed) : null;*/

echo 'Name: Pannawitch Surname: Trathongkum <br>ID: 6830202540 <br>Major: Science Year: 2';
echo "<br>Age: {$age}";
if ($age > 20 || $age == 20) {
    echo 'Reaching the age of majority';
}elseif ($age < 20){
    echo 'underage';
}
else {
    if( $age != 20 && $age < 0){
    echo 'age is not in a number';    
}
echo($age >= 20) ? 'Reaching the age of majority' : 'underage';//short hand if

switch ($age) {
    case 20:
        echo "Reaching the age of majority";
        break;
    case 19:
    case 18:
        echo "wait for 1-2 year to reaching the age of majority";
        break;
    default:
    echo "you're age isn't in range 18-20";
}
}
?>