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


class Car
{
    public $model;
    public $color;
    public function __construct(string $Model, string $Color)
    {
        $this->model = $Model;
        $this->color = $Color;
    }
}

$Kijang = new Car("Kijang", "Biru");
echo $Kijang->model;
echo $Kijang->color;


$colors = array("red", "green", "blue", "yellow");

foreach ($colors as &$x) {
    if ($x == "blue")
        $x = "pink";
}

var_dump($colors);

$dateTest = date("l");
$dateNow = date("l, d/m/y");

echo "today is $dateTest";
echo "today is $dateNow(full format)"







    ?>