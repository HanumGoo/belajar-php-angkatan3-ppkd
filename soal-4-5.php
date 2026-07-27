<?php
//soal no 4
$angka1 = 2;
$angka2 = 2;
$total1 = multiplyFunction($angka1, $angka2);
echo "
    <pre>
    angka sendiri       : $angka1
    angka teman         : $angka2
    angka total         : $total1

    </pre>
";

//soal no 5
$u_sendiri = 100;
$u_teman = 200;
$total = addFunction($u_sendiri, $u_teman);
echo "
    <pre>
    angka sendiri       : $u_sendiri
    angka teman         : $u_teman
    angka total         : $total

    </pre>
";

function multiplyFunction(float $number1, float $number2)
{
    return $number1 * $number2;
}
function addFunction(float $number1, float $number2)
{
    return $number1 + $number2;
}
?>