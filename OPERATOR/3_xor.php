<?php

// XOR OPERATOR

/***
 * The logical XOR (exclusive or) operator returns TRUE if either of its operands are TRUE, but not both.
 * TRUE xor TRUE;    // Evaluates to: FALSE
 * FALSE xor TRUE;   // Evaluates to: TRUE
 * TRUE xor FALSE;   // Evaluates to: TRUE
 * FALSE xor FALSE;  // Evaluates to: FALSE
 * 
 * 
 * The Xor Operator
6 min
The logical operator xor stands for exclusive or. It takes two different boolean values or expressions 



as its operands and returns a single boolean value. Unlike regular or which evaluates to TRUE if either its left operand 
or its right operand evaluates to TRUE, xor evaluates to TRUE only if either its left operand or its right operand evaluates 
to TRUE, but not both.
 */

$is_wearing_glasses = TRUE;
$is_wearing_contacts = TRUE;

if ($is_wearing_glasses xor $is_wearing_contacts){
  echo "Your vision is corrected!";
} else {
  echo "Your vision is impaired.";
}

echo"\n";


//

$fruit = "banana";
$protein = "pork";

// Write your code below:
if ($fruit == "banana" xor $protein == "chicken"){
  echo "Dig in!";
} 

echo "\n";



$is_admin = FALSE;
$is_user = TRUE;
if ($is_admin or $is_user){
  echo "You can change the password.\n";
}


$correct_pin = TRUE;
$sufficient_funds = TRUE;
if ($correct_pin and $sufficient_funds){
  echo "You can make the withdrawal.";
}

echo "\n";


 include "top_bread.php";
  include "mayo.php";
  include "lettuce.php";
  
  echo "Sliced, ripe tomatoes\nBacon\nTurkey\n";
  
  include "bottom_bread.php";

?>