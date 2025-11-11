<?php

//* reference assignment operator =&

/***
 * When we assign by reference we’re saying that the variable on the left
 *  of the operator should point, or refer, to the exact same data as the 
 * variable on the right. With assignment by reference, changes made to one
 *  variable will affect the other:
 */


/* Imagine a lot of code here */  
  $very_bad_unclear_name = "15 chicken wings";

// Write your code here:
  $order =& $very_bad_unclear_name; 

  $order .= ", 1 cheeseburger";

  $order .= ", 3 side salads";
    
  // Don't change the line below
  echo "\nYour order is: $very_bad_unclear_name.";


  //* Review

  echo "Hello, Learner!";

	echo "\nWe hope you enjoyed this lesson.";
    
  echo "\nAre you excited?" . "\nTo learn more?";
    
  $favorite_language = "PHP";

  $message = "$favorite_language is by far our favorite language.";

  $message .= " It's yours now too, right?";
    
  echo "\n" . $message . " Right?!";  

?>