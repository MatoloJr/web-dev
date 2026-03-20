<?php
$a = 0;
$b = "0";
$c = "";

if ($a == $b) {
    echo "a == b: TRUE<br>"; // TRUE: value is the same, type is ignored
}

if ($a == $c) {
    echo "a == c: TRUE<br>"; // TRUE: both are loosely considered empty
}

if ($a === $b) {
    echo "a === b: TRUE<br>";
} else {
    echo "a === b: FALSE<br>"; // FALSE: $a is int, $b is string
}

if ($a === $c) {
    echo "a === c: TRUE<br>";
} else {
    echo "a === c: FALSE<br>"; // FALSE: $a is int, $c is string (empty string)
}
?>
