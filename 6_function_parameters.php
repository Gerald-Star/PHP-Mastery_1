<?php 
 // Function with parameters



function expectTwo($first, $second)
{
  return "First: $first, Second: $second";
}

echo expectTwo("test", "value\n") ; // ✅ Works


//! Default parameter values

function defaultTwo($first, $second = "default")
{
  return "First: $first, Second: $second";
}

echo defaultTwo("test"); // ✅ Works: Second becomes "default"
echo "\n";

// More Examples

// Write your code below:
function calculateArea($height, $width)
{
  return $height * $width;
}

function calculateVolume($height, $width, $depth)
{
  return $height * $width * $depth;
}  

echo calculateArea(5, 10);
echo "\n";
echo calculateVolume(4, 11, 7);
echo "\n";


//! More practice with return values and default parameters

/***
 * 
 * function sayCustomHello($name)
{
  echo "Hello, $name!";
};

sayCustomHello(); // Causes an error!

 */

function greetFriend($name = "old chum")
{
  echo "Hello, $name!";
};

greetFriend("Marvin"); // Prints: Hello, Marvin!
echo "\n";
greetFriend(); // Prints: Hello, old chum!
echo "\n";


function calculateTip($total, $tip = 20)
{
  return $total * (1 + $tip/100);
}

/*
// An Alternate Version:
function calculateTip($total, $tip = 20)
{
  return $total + ($total * $tip/100);
}
*/

echo calculateTip(100, 25);
echo "\n";
echo calculateTip(100); 
echo "\n";
echo calculateTip(65, 15); 

?>