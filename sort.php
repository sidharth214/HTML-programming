<?php
$students=array("alis","bobby","charlie","david","erling");
echo "<h2>original array:</h2>";
print_r($students);
asort($students);
echo "<h2>Array Sorted in Ascending Order(asort):</h2>";
print_r($students);
arsort($students);
echo"<h2>Array sorted in Descending order(arsort):</h2>";
print_r($students);
?>



