<?php

/*****
 * Variable Scope
 */

function calculateDaysLeft($feed_quantity, $number, $rate)
{
  $result = $feed_quantity / ($number * $rate);
  return $result;
}
echo calculateDaysLeft(300, 2, 30);

/***
 * You can immediately see that this function depends on three pieces of information to provide an answer:

$feed_quantity
$number
$rate
We also echo what is returned by the function, instead of a variable from inside the function. If we attempted to:

 */

/**
 * ?echo $result;


outside of the function, it would throw an error (Undefined variable). This is due to variable scope. Each function has its own local scope. This means that any 
variables
Preview: Docs Loading link description
 defined within the function’s code block can only be accessed within the code block itself.
 */


 /**
  * However, if many 
functions
Preview: Docs Functions are blocks of code that can be repeatedly called by other code when it executes. A function is not called when it is defined, but only when another part of the code executes the function. The syntax for a user defined function in PHP is similar to other languages: php function functionName(parameters) { code to execute; }
 depend on the same piece of information, it can be beneficial to have a variable that can be accessed anywhere without being passed in. To do this, we have to use the global keyword to tell PHP to look in the global scope for the variable, instead of the local scope of the function.
  */

$feed_quantity = 300;
function calculateDaysLeft_1($number, $rate)
{
  global $feed_quantity;
  $result = $feed_quantity / ($number * $rate);
  return $result;
}
echo calculateDaysLeft_1(2, 120);


/**
 * When using this pattern, it becomes slightly more difficult to determine what information this function depends on. Make sure to consider this trade-off when implementing your own functions.

Note that the global keyword is not used when invoking functions. Once a function has been defined, it can be used within the same code block or even within other function code blocks. This code will print “This works!” to the console.
 */



$language = "PHP";
$topic = "scope";

function generateLessonName($concept)
{
  global $language;
  return $language . ": " . $concept;
}

echo generateLessonName($topic);

 ?>