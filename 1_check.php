<?php

// Your PHP code starts here:
echo "This is working correctly.";
echo "No errors now.";
echo "\n",
// Variable assignment and output
$dog_name = "Tadpole";
echo $dog_name; 
// Prints: Tadpole
echo "\n"; // this is not correct

// Concatenation and output

echo "My dog is named " . $dog_name; 
// Prints: My dog is named Tadpole

// Variable reassignment - watch the case sensitivity especially the newline
$name = "Aisle Nevertell";

$language = "PHP"; 

echo "\nHey, I'm " . $name;

echo "\nI'm learning " . $language; // corrected newline character

?>

<?php

// Variable Parsing

$dog_name = "Tadpole";
$favorite_food = "salmon";
$color = "brown";

echo "I have a $color dog named $dog_name and her favorite food is $favorite_food.";
// Prints: I have a brown dog named Tadpole and her favorite food is salmon.


$toy = "frisbee";
echo "\nAlex likes playing with $toy";

// indicate the variable name by wrapping it in curly braces
// Examples
$noun = "city";
$adjective = "big";
$verb = "stay";

  echo "\nThe world's most beloved $noun was very $adjective and loved to $verb every single day.";
// echo "\nI have always been obsessed with $nouns. I'm $adjectiveish. I'm always $verbing.";

echo "\nI have always been obsessed with ${noun}s. I'm ${adjective}ish. I'm always ${verb}ing.";

?>

<?php

/**
 * ?The process of assigning a new value to a variable is called reassignment. 
 * We reassign a variable using the assignment operator on a variable that’s already been declared:
 */



// Add your code here:
  $movie = "The Matrix";
  $old_favorite = $movie;

  echo "I'm a fickle person, my favorite movie used to be $movie.";
  
// Add a statement here:
  $movie = "Dunkirk";
  
  echo "\nBut now my favorite is $movie.";
  
// Add a statement below:
  echo "\nBut I'll always have a special place in my heart for $old_favorite.";
?>