<?php
// userInput.php
// This file processes user input from a URL query string.
$num = readline("Enter a number: ");
// This code retrieves a number from the URL query string and assigns it to the variable $num.
// It is typically used in a web application to process user input or perform calculations based on the provided number.

if ($num % 2 == 0) {
    echo "The number $num is even.";
} else {
    echo "The number $num is odd.";
}
?>