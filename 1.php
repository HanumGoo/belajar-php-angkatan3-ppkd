<?php
// ini komentar
echo "<a href=''>mother father</a>";
$nama = "Udin";
$usia = 25;
$hidup = true;
$mati = false;
$kosong = null;

echo "<a href=''>Halo, nama saya $nama. Umur saya $usia</a><br>";
echo "Halo, nama saya " . $nama . ", usia saya " . $usia . "tahun";
var_dump($nama);

const JABATAN = "Manager"; // konstanta 
define("NAMA", "Santi");
echo "<br>" . JABATAN;
echo "<br>" . NAMA;

// array = struktur data yang dapat menyimpan banyaknya elemen
$fruits = ["banana", "apple", "orange", "dragon"];

// banana index is 0
// apple index is 1
// orange index is 2
// dragon index is 3
echo "<br>" . $fruits[3];
array_push($fruits, "strawberry");
array_pop($fruits);
echo "<ul>";
foreach ($fruits as $key => $value) {
    echo "<li>$value</li>";
}
echo "</ul><br>";
var_dump($fruits);


$cars = [["model", "Toyota"], ["model", "Gemini"], ["model", "Mastercard"]];
$carsDetail = [
    [
        "brand" => "Toyota",
        "year" => 2020,
        "color" => "Black"
    ],
    [
        "brand" => "Gemini",
        "year" => 2021,
        "color" => "White"
    ],
    [
        "brand" => "Mastercard",
        "year" => 2022,
        "color" => "Green"
    ]
];
//echo "<br>" . $carsDetail[0]["brand"];
echo "<br><ul>";
foreach ($carsDetail[0] as $key => $value) {
    echo "<li>" . $value . "</li>";
}
echo "</ul>";

echo "<br>" . $carsDetail[1]["color"];

echo "<br><ul>";
foreach ($carsDetail as $key => $value) {
    echo "<li>" . $key + 1 . "</li>";
    foreach ($value as $values => $another_value) {
        // if ($value['brand'] == "Gemini") {
        //     continue;
        // }
        echo "<li>" . $another_value . "</li>";
    }

}
echo "</ul>";


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <p>its not that compliment that you've been told me around. its just so unexpected</p>
</body>

</html>