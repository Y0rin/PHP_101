<?php
#LESSON 2: CONSTANTS VARIABLE
#Value is unable to be changed ONCE DEFINED
#define("CONSTANT_NAME", "value");
#Convention is to use UPPERCASE letters for constant names
#Constants do not use the $ sign
#Constants can be accessed anywhere in the script (GLOBAL SCOPE)
#Constants can store string, integer, float, boolean, AND ARRAY values (since PHP 5.6/7.0).
#Constants CANNOT store objects or resources (unless using complex expressions since PHP 8.1/8.2).
#Use defined("CONSTANT_NAME") to check if a constant is defined
#Using an undefined constant will generate a notice
#Constants are global in scope
#Constants can be defined using the define() function OR the const keyword (const is preferred outside of conditional blocks)
#Constants are ALWAYS case-sensitive in modern PHP (PHP 7.3+).
#The third argument to define() for case-insensitivity is DEPRECATED and ignored since PHP 7.3.0.
#Example:

define("CATNAME", "whiskers");
define ("OWNER1", "Alicia");

// FIX 1: Added space before OWNER1 in the string for proper output formatting.
echo "<h2>My Name is " . OWNER1 . " and My Cat's Name is " . CATNAME . "</h2>";

#check if constant is defined
echo defined("CATNAME") ? "<p>The constant CATNAME is defined.</p>" : "<p>The constant CATNAME is not defined.</p>";
// FIX 2: Corrected the constant name in the defined() check from 'OWNER' to 'OWNER1'
echo defined('OWNER1') ? "<p>The constant OWNER1 is defined.</P>" : "<p>The constant OWNER1 is not defined.</P>";

#example of undefined constant
// echo "<h2>" . UNDEFINED_CONSTANT . "</h2>"; // This will generate a notice
echo defined('UNDEFINED_CONSTANT') ? "<p>The constant UNDEFINED_CONSTANT is defined.</p>" : "<p>The constant UNDEFINED_CONSTANT is not defined.</p>";

#example of case-insensitive constant
DEFINE('OWNERSHIP','NO');
#define("DOGNAME", "Buddy", true); // true makes it case-insensitive  !!!!HOWEVER THIS IS DEPRECATED AS OF PHP 7.3.0!!!!!!
define("DOGNAME", "Buddy"); // Recommended way without case-insensitivity

#echo "<h2>My Dog's Name is " . dogname . "</h2>"; // Accessing with different case WILL CAUSE A NOTICE IN MODERN PHP VERSIONS
echo "<h2>My Dog's Name is " . DOGNAME . "</h2>"; // Correct case

// Displaying 1 (True)
echo "OWNERSHIP defined status: " . (int)defined("OWNERSHIP");
echo "<br>";

// Displaying 0 (False)
echo "NO_VALUE defined status: " . (int)defined("NO_VALUE");
echo "<br>";

#OR YOU CAN USE CONST INSEAD OF DEFINE() FUNCTION
const PI = 3.14159;
echo "<h2>The value of PI is " . PI . "</h2>";


//THE MAIN DIFFERENCE BETWEEN DEFINE() AND CONST IS THAT CONST IS A LANGUAGE CONSTRUCT USED TO DEFINE CONSTANTS GLOBALLY OR WITHIN CLASSES, WHILE DEFINE() IS A FUNCTION.
#const IS GENERALLY PREFERRED for non-conditional, global constants.
#example of CONST in a class
class Circle {
    // Class constants are defined using 'const' and accessed with 'self::' or 'ClassName::'
    const PI = 3.14159;

    public function getCircumference($radius) {
        return 2 * self::PI * $radius;
    }
}
$circle = new Circle();
echo "<p>Circle Circumference: " . $circle->getCircumference(5) . "</p>";

#CONSTANTS CREATED WITH CONST KEYWORD ARE DEFINED AT COMPILE TIME (EARLIER), WHILE CONSTANTS CREATED WITH DEFINE() FUNCTION ARE DEFINED AT RUNTIME.
#Hence, YOU CANNOT USE CONST KEYWORD WITHIN YOUR CONTROL STRUCTURES (EX: LOOPS, IF/ELSE) BUT YOU CAN DEFINE CONSTANTS USING THE DEFINE() FUNCTION.

#Example of defining constant within conditional block using define()
if (true){
    #const CONDITIONAL_CONST = "I am defined within a conditional block.";
    
    define ("ANOTHER_CONDITIONAL_CONST", "I am also defined within a conditional block.");
}

#MAGIC CONSTANTS
#Predefined constants in PHP that provide information about the script's context
echo "<h3>Magic Constants:</h3>";
echo "<p>Current File: " . __FILE__ . "</p>";
echo "<p>Current Line: " . __LINE__ . "</p>";
echo "<p>Current Directory: " . __DIR__ . "</p>";
echo "<p>Current Function: " . __FUNCTION__ . "</p>";
echo "<p>Current Class: " . __CLASS__ . "</p>";
echo "<p>Current Trait: " . __TRAIT__ . "</p>";
echo "<p>Current Method: " . __METHOD__ . "</p>";
 
#variable Variables
#A variable whose name is stored in another variable

// 1. Define the first variable. Its value will be the NAME of the second variable.
$food = "fruit";
// 2. Define the variable variable.
// This sets a variable named $fruit (because $food = "fruit") to the value "apple".
$$food = "apple";

// 3. Print the result to prove the variable ($fruit) was created dynamically.

echo "The value of \$food is: $food" . "\n";
echo "The value of \$\$food (which is \$fruit) is: " . $$food . "\n";
echo "The value of \$fruit is: " . $fruit . "\n";

// Expected Output:
// The value of $food is: fruit
// The value of $$food (which is $fruit) is: apple
// The value of $fruit is: apple
