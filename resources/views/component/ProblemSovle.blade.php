<?php

//probolem number: 2
function checkOddEven($number) {
    if ($number % 2 == 0) {
        echo "$number is Even";
    } else {
        echo "$number is Odd";
    }
}

checkOddEven(5); 
checkOddEven(10);

//problem number: 3

//1. Find the largest number.
// 2. Find the smallest number.
// 3. Calculate the sum of all numbers.
// 4. Sort the array in ascending order
 $number = [10, 5, 8, 20, 3, 15];
$largest = max($number);
$smallest = min($number);
$sum = array_sum($number);
sort($number);  
echo "Largest number: " . $largest . "\n";
echo "Smallest number: " . $smallest . "\n";
echo "Sum of all numbers: " . $sum . "\n";
echo "Sorted array: " . implode(", ", $number) . "\n";


?>