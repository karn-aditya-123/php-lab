<?php
$str= "Hello world";
// string length
echo "length:" .strlen($str) . "<br>";
//word count
echo "words:" . str_word_count($str)."<br>";
//Reverse string
echo "Reversed:" .strrev($str)."<br>";
//Replace word
echo "Replaced:" .str_replace("world", "php", $str). "<br>";
 ?>
