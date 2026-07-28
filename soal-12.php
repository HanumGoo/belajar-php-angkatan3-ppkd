<?php
if (isset($_POST['kirim'])) {

    $firstNumber = (float) $_POST['number1'];
    $secondNumber = (float) $_POST['number2'];
    $thirdNumber = (float) $_POST['number3'];

    $theBiggest = numberBiggestCheck($firstNumber, $secondNumber, $thirdNumber);
    echo "the biggest number $theBiggest";
    // if ($firstNumber >= $secondNumber && $firstNumber >= $thirdNumber) {
    //     echo "the biggest is the first Number : $firstNumber";
    // } else if ($secondNumber >= $firstNumber && $secondNumber >= $thirdNumber) {
    //     echo "the biggest is the second Number : $secondNumber";
    // } else {
    //     echo "the biggest is the third Number : $thirdNumber";
    // }



}
function numberBiggestCheck(float $number1, float $number2, float $number3)
{
    return max($number1, $number2, $number3);
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <label for="">Number 1</label>
        <br>
        <input type="number" name="number1" step="any">
        <br>
        <label for="">Number 2</label>
        <br>
        <input type="number" name="number2" step="any">
        <br>
        <label for="">Number 3</label>
        <br>
        <input type="number" name="number3" step="any">
        <br>
        <button type="submit" name="kirim">check</button>
    </form>
</body>

</html>