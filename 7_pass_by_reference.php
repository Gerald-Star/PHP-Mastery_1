<?php 
/****
 * ? Pass By Reference

We can invoke  functions Preview: Docs Functions are blocks of code that can be repeatedly 
called by other code when it executes. A function is not called when it is defined, but only
when another part of the code executes the function. The syntax for a user defined function 
in PHP is similar to other languages: php function functionName(parameters) { code to execute; }
 with variables
Preview: Docs Loading link description
 or with values directly. When we invoke a function with a variable as its argument, 
 it’s as if we’re assigning the value held by that variable to the function’s parameter. 
 We assign a copy of the value held by the argument variable. The variable argument and 
 the parameter are distinct entities; changes made inside the function to the parameter 
 will not affect the variable that was passed in:
 */

 
function addX ($param)
{
  $param = $param . "X";
  echo $param;
};
$word = "Hello";
addX($word); // Prints: HelloX
echo "\n";
echo $word; // Prints: Hello
echo "\n";

//! Now, let’s see how to pass by reference. When we pass by reference

$string_one = "you have teeth";
$string_two = "toads are nice";
$string_three = "brown is my favorite color";

// Write your code below:
function convertToQuestion(&$str)
{
  $str = "Do you think " . $str . "?\n";
}


convertToQuestion($string_one);
convertToQuestion($string_two);
convertToQuestion($string_three);

echo $string_one;
echo "\n";
echo $string_two;
echo "\n";
echo $string_three;

?>