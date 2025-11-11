<?php

function greetLearner()
{
  echo "Hello, Learner!\n";
  echo "I hope you're enjoying PHP!\n";
  echo "Love, Codecademy";
}

greetLearner(); // invoking function
/*
Prints:
Hello, Learner!
I hope you're enjoying PHP!
Love, Codecademy
*/



// Function with parameters
function personalizedGreet($name)
{
  echo "\nHello, " . $name . "!\n";
  echo "I hope you're enjoying PHP, " . $name . "!\n";
  echo "Love, Codecademy\n";
}

personalizedGreet("Aisle");


// Function with multiple parameters
function fullGreet($first_name, $last_name)
{
  echo "\nHello, " . $first_name . " " . $last_name . "!\n";
  echo "I hope you're enjoying PHP, " . $first_name . "!\n";
  echo "Love, Codecademy\n";
}

fullGreet("Aisle", "Nevertell");


// Function with return statement
function getGreetMessage($name)
{
  $message = "\nHello, " . $name . "!\n";
  $message .= "I hope you're learning PHP, " . $name . "!\n";
  $message .= "Love, PHP\n";
  return $message;
}

$greet_message = getGreetMessage("Aisle");
echo $greet_message;


// Function with multiple parameters and return statement
function getFullGreetMessage($first_name, $last_name)
{
  $message = "\nHello, " . $first_name . " " . $last_name . "!\n";
  $message .= "I hope you're learning PHP, " . $first_name . "!\n";
  $message .= "Love, PHP\n";
  return $message;
}

$full_greet_message = getFullGreetMessage("Aisle", "Nevertell");
echo $full_greet_message;


function countdown() 
{
  echo "\n4, 3, 2, 1, ";
  return "\nblastoff!";
}
$return_value = countdown(); // Prints: 4, 3, 2, 1, 
echo $return_value; // Prints: blastoff!

/****
 * Write a function printStringReturnNumber() which prints a string and returns a number value.

Checkpoint 2 Passed
2.
Capture your function’s return value in a variable named $my_num.

Checkpoint 3 Passed
3.
Use echo to print your $my_num variable.
 */

// Write your code below:
  function printStringReturnNumber() {
    echo "\nMy best learning";
    return "\n 12";
  }

  $my_num = printStringReturnNumber();
  echo $my_num;




 

?>