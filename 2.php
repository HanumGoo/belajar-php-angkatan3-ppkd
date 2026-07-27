<?php
$nama = 2;
if ($nama === "2") {
    echo "sucess";
} else {
    echo "wrong";
}
echo "<br>";
$score = -1;
if ($score > 100) {
    echo "kelebihan bos";
} else if ($score < 0) {
    echo "kekurangan bos";
} else if ($score >= 90) {
    echo "big success";
} else if ($score >= 80) {
    echo "success";
} else if ($score >= 70) {
    echo "just success";
} else {
    echo "you failed";
}

$warna = "Hitam";
$warnaLower = strtolower($warna);
echo "<br> orang ";
switch ($warnaLower) {
    case "hitam":
        echo "ini Hitam";
        break;
    case "putih":
        echo "ini Putih";
        break;
    case "kuning":
        echo "ini Kuning";
        break;
    default:
        echo "tidak terdaftar";
        break;
}

//looping atau perulangan = 
//struktur kode yang digunakan 
//untuk menjalankan blok kode selama kondisi terpenuhi
// for, while, do.. while, foreach

for ($i = 0; $i <= 10; $i++) {
    echo "<br>" . $i . " NEGA";
}

$a = 0;
while ($a <= 10) {
    echo "<br>" . $a . " NOGA";
    $a++;
}

do {
    echo "<br>" . $a . " NAGA";
    $a++;
} while ($a <= 20);

$x = 5;
$y = 5;
$namer = "tobias";
$namer = "tobias1";
function myFunction()
{
    $GLOBALS['namer'] = "posy";
}
myFunction();
echo "<br>" . $namer;

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

</body>

</html>