<?php
// Define the array of strings
$strings = ["Hello", "World", "PHP", "Programming"];

// Loop through each string
foreach ($strings as $string) {
    // Count the number of vowels
    $vowelCount = preg_match_all('/[aeiouAEIOU]/', $string);

    // Reverse the string
    $reversed = strrev($string);

    // Print the result
    echo "Original String: $string, Vowel Count: $vowelCount, Reversed String: $reversed\n\n";
}
?>
