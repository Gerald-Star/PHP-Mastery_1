<?php
namespace Codecademy;


/**
 * 
*/


echo("This works!\n");

echo "This also works!\n";

//echo("This would NOT work", "\n");

echo "Buuuut!", " ", "This", " ", "does!", "\n";



/****
 * ? Built-in Functions
 * PHP includes useful built-in 
functions
Preview: Docs Loading link description
 for getting information about 
variables
Preview: Docs Variables store data for later use, and allow their contents to be updated or changed.
. The gettype() function takes a variable as its argument and returns a string value representing the data type of the argument
 */


$name = "Aisle Nevertell";
$age = 1000000;

echo gettype($name); // Prints: string

echo gettype($age); // Prints: integer



/*
 * Notice that we didn’t write a definition for the gettype() function ourselves—it’s built into PHP. Since the function is included within the language itself, we can just call it anywhere within our PHP code.

Let’s take a look at another built-in function! 
* The var_dump() function also takes a variable argument. It prints details about the argument it receives.
 */

var_dump($name); // Prints: string(15) "Aisle Nevertell"

var_dump($age); // Prints: int(1000000)


/***
 * In the code above, we first used var_dump() to print information about the variable $name. 
 * string(15)—the variable’s type and length—were printed followed by the value held by the variable.

Next, we used var_dump() to print information about the variable $age. Here, the integer is 
printed within the parentheses.
 */


//namespace Codecademy;

$first = "Welcome to the magical world of built-in functions.";
  
$second = 82137012983; 

//Write your code below:

echo gettype($first);

echo gettype($second);

var_dump($first);

var_dump($second);

?>