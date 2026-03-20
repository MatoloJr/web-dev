/*
// this code runs in the browser console not in node.js
let num1 = prompt("Enter the first number:");
let num2 = prompt("Enter the second number:");

let sum = num1 + num2;

alert("Sum is: " + sum);
*/

//this code can run in the terminal (not console) in node.js
// Import the built-in 'readline' module to handle user input from the command line
const readline = require('readline');

// Create an interface to read input and write output via the console
const rl = readline.createInterface({
  input: process.stdin,   // Read input from the standard input (keyboard)
  output: process.stdout  // Write output to the standard output (console)
});

// Ask the user to enter the first number
rl.question("Enter the first number: ", function(num1) {

  // After receiving the first input, ask for the second number
  rl.question("Enter the second number: ", function(num2) {

    // Convert both inputs from strings to numbers and calculate the sum
    let sum = Number(num1) + Number(num2);

    // Display the result to the console
    console.log("Sum is: " + sum);

    // Close the readline interface to end the program
    rl.close();
  });
});

