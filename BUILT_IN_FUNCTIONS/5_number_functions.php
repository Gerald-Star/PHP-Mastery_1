<?php


/***
 * Number Functions
 * PHP includes several built-in
 * The abs() function returns the absolute value of its number argument:
 */

echo abs(-10.99); // Prints: 10.99

echo abs(127); // Prints: 127

echo round(1.2); // Prints: 1

echo round(1.5); // Prints: 2

echo round(1298736.821763876); // Prints: 1298737


// Write your code below:
function calculateDistance($first, $second)
{
  return abs($first - $second);
}

function calculateTip($total)
{
  return round($total * 1.18);
}

//Tests:
echo calculateDistance(-1, 4); // Prints: 5
echo "\n";
echo calculateDistance(4, -1); // Prints: 5
echo "\n";
echo calculateDistance(3, 7); // Prints: 4
echo "\n";
echo calculateDistance(7, 3); // Prints: 4
echo "\n";
echo calculateTip(100); // Prints 118 
echo "\n";
echo calculateTip(35); // Prints 41
echo "\n";
echo calculateTip(88.77); //Prints 105
echo "\n";


// GENERATING RANDOM NUMBERS

$max = getrandmax(); 

echo $max;

echo rand(); // Prints a number between 0 and $max
echo "\n";

// 
echo rand(1, 2); // Prints either 1 or 2

echo rand(5, 10); // Prints a number between 5 and 10 (inclusive!)

echo rand(1, 100); // Prints a number between 1 and 100 (inclusive!)
echo "\n";

//

echo getrandmax();
echo "\n";
echo rand();
echo "\n";
echo rand(1, 52);


//? FINDING FUNCTIONS


// Write your code below:
function convertToShout($str)
{
  return strtoupper($str) . "!";
}

function tipGenerously($cost)
{
  return ceil($cost * 1.2);
}

function calculateCircleArea($diameter)
{
  return pi() * ($diameter/2)**2;
}

//Tests: 
echo convertToShout("woah there, buddy"); 
// Prints: WOAH THERE, BUDDY!
echo "\n";
echo convertToShout("i just don't know");
// Prints: I JUST DON'T KNOW!
echo "\n";
echo tipGenerously(100.00); // Prints: 120
echo "\n";
echo tipGenerously(982.27); // Prints: 1179
echo "\n";
echo calculateCircleArea(6); 
// Prints: 28.274333882308
echo "\n";
echo calculateCircleArea(29); 
// Prints 660.51985541725  


// !

$string_var = "Check it out";
echo strtoupper($string_var) . "!\n";

echo ceil(8.873);
echo "\n";
  
echo pi();
echo "\n";

echo str_pad("PHP", 30, "*^*-", STR_PAD_BOTH);
echo "\n";

echo getrandmax();
echo "\n";

echo rand();
echo "\n";

echo rand(1, 52);
echo "\n";

echo abs(-1287);
echo "\n";

echo round(8723.999);
echo "\n";

echo substr_count($string_var, " ");
echo "\n";

echo strrev("\n.pu ti peeK .taerg gniod er'uoY");

echo strtolower("SOON, tHiS WILL Look NoRmAL.\n");

echo str_repeat("There's no place like home.\n", 3);

echo gettype($string_var);
echo "\n";
echo var_dump($string_var);

?>