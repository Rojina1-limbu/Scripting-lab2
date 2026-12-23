<?php
function findIndex($array, $string) {
    return array_search($string, $array);
}

$arr = ["Apple", "Banana", "Mango","guava"];
echo "Index of 'guava': " .findIndex($arr, "guava");
?>
