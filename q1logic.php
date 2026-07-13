<?php

$number = $_POST['number'];

function isPrime($num)
{
    if ($num <= 1) {
        return false;
    }
    for ($i = 2; $i < $num; $i++) {
        if ($num % $i == 0) {
            return false;
        }
    }
    return true;
}

for ($i = 2; $i <= $number; $i++) {
    if (isPrime($i)) {
        echo $i . "<br>";
    }
}

?>