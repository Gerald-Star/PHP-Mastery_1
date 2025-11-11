<?php

/***
 * The value returned from a function is just that—a value. 
 * This means it can be used in any manner we would normally use a value of that type. 
 */


function returnFive() 
{
  return 5;
}

echo returnFive() . "\n";
echo (5 + 3) . "\n";
echo ($num + 3) . "\n";
echo (returnFive() + 3) . "\n";

// Use echo to return three values

function first()
{
  return "You did it!\n";
}

function second()
{
  return "You're amazing!\n";
}

function third()
{
  return "You're a coding hero!\n";
}

// Write your code below:

echo first() . second() . third();



 /***
   * The return keyword immediately stops a function. 
   * This means that any code after a return won’t run.

Let’s compare two different functions: announceRunning() and announceRunning2(). 
The first of these is defined as follows:
   */
function announceRunning()
{
  echo "\nThe first function is running!\n";
  return "\nThis is the return value of the first function.";
}

$first_result = announceRunning();
echo $first_result;

// Now, here’s the second function:

function announceRunning2()
{
  return "\nThis is the return value of the second function.";
  echo "\nP.S., I love you";
}

$second_result = announceRunning2();
echo $second_result;
// Note that "P.S., I love you" is never printed because it comes after the return statement.

//?More functions examples


function notFound()
{
  echo "ERROR: Page not found!\n";
  return 404;
}

function greetLearner1()
{
  echo "Hello, Learner!\n";
  echo "I hope you're (still) enjoying PHP!\n";
  echo "Love, Codecademy\n";
  return "<3";
}

// Don't change the code below:

$error = notFound(); 
$heart = greetLearner1();

echo "I received a $error, but it's ok because I also received $heart.\n";



// Function that returns multiple values in an array


// Function that returns multiple values in an array
function getUserInfo()
{
  $name = "Aisle Nevertell";
  $age = 28;
  $email = "aisle@example.com";

  return array($name, $age, $email);
}

// Example usage:
list($name, $age, $email) = getUserInfo();

echo "Name: $name\n";
echo "Age: $age\n";
echo "Email: $email\n";

/****
 * Explanation

return array(...) returns multiple values.

list($name, $age, $email) unpacks the returned array into variables.
 */

?>