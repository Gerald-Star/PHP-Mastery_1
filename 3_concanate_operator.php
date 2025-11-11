<?php

$full_name = "Aisle" . " Nevertell";
echo $full_name; // Prints: Aisle Nevertell



$greeting = "Hello, " . $full_name . "! Welcome to " . "PHP programming.";
echo "\n" . $greeting; // Prints: Hello, Aisle Nevertell! Welcome to PHP programming.


//This is true even for more complex operations:


// Concatenate multiple strings and variables
$course = "PHP";
$welcome_message = "Welcome to " . $course . " programming, " . $full_name . "!";
echo "\n" . $welcome_message; // Prints: Welcome to PHP programming, Ais


 //concatenating assignment operator (.=).

$full_names = "Geneis";
$full_names .= " Bobo";
echo "\n" . $full_names; // Prints: Aisle Nevertell




  echo "I'm going on a picnic!";

  $sentence = "\nI'm going on a picnic, and I'm taking apples";

  echo $sentence;

// Write your code below:

  $sentence .= ", bananas";
  
   echo $sentence;
   
   $sentence .= ", carrots";

   echo $sentence;

?>