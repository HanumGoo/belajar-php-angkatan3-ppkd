<?php
$dataStr = "sheehan";
$dataInt = 30;
echo str_word_count($dataStr);
var_dump(str_contains($dataStr, "H"));

echo "<br>";
$myInt = 5;
$myFloat = 10.2;
$myNumericString = "10";
$maxInteger = PHP_INT_MAX;
$maxFloat = PHP_FLOAT_MAX;
$isInfinite = $maxFloat + 1;
$nan = NAN;
$toFloat = floatval($myInt);
var_dump(is_numeric($dataStr));

var_dump(isNotANumber($nan));
function isNotANumber(float $number)
{
    return is_nan($number);
}

$mytestingArray =
    ["name" => "sheehan", "age" => 30]
;
$toObj = (object) $mytestingArray;
echo "<br>";
var_dump($toObj);

?>