<?php
//Homework 3: Practicing PHP
//Author: Jacob Amey
//Email: jamey@genesee.edu

//Loops

//Create an array of the even numbers from one to $n where $n is a variable.
//The for loop was much easier and the while loop confused me
//Generates an array of even numbers from 1 up to $n using a for/while loop.
//Parameters: The maximum number in the range. Returns: An array of even integers from 2 to $n.

function getEvenNumbers($n) {
    $evens = [];
    for ($i = 2; $i <= $n; $i += 2) {
        $evens[] = $i;
    }
    return $evens;
}
function getEvenNumbersWhile($n) {
    $evens = [];
    $i = 2;
    while ($i <= $n) {
        $evens[] = $i;
        $i += 2;
    }
    return $evens;
}

//Echo all numbers from 1 to 30 that are divisible by 2 or 3 (or both!)
//The while loop seemed easier to me
//Prints all numbers from 1 to 30 that are divisible by 2 or 3 using a for/while loop.
//Parameters:N/A Returns: N/A

function printDivisibles() {
    for ($i = 1; $i <= 30; $i++) {
        if ($i % 2 == 0 || $i % 3 == 0) echo "$i ";
    }
    echo "\n";
}
function printDivisiblesWhile() {
    $i = 1;
    while ($i <= 30) {
        if ($i % 2 == 0 || $i % 3 == 0) echo "$i ";
        $i++;
    }
    echo "\n";
}


//ARRAYS
//Calculates and returns the sum of all  values in an array using array_reduce.
//Parameters: $array An array of numeric values. Returns: int/float: The total sum of the array elements.

function sumArray($array) {
    return array_reduce($array, function($sum, $num) {
        return $sum + $num;
    }, 0);
}


//Functions
//Removes all vowels from a string.
//Parameters: $str the input string. Returns: The string with vowels removed.

function removeVowels($str) {
    return preg_replace('/[aeiouAEIOU]/', '', $str);
}

// Challenge: Anagrams
//Determines whether two strings are anagrams or not.
//Parameters: $a First word + $b Second word. Returns: True if the strings are anagrams false if not

function isAnagram($a, $b) {
    $a = strtolower(str_replace(" ", "", $a));
    $b = strtolower(str_replace(" ", "", $b));
}
    return count_chars($a, 1) == count_chars($b, 1);
if (isAnagram("listen", "silent")) {
    echo "True";
} else {
    echo "False";
}

?>