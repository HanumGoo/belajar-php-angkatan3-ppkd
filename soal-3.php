<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first1 = $_POST['first1'];
    $second1 = $_POST['second1'];
    $third1 = $_POST['third1'];
    // $first = "HA";
    // $second = "no";
    // $third = "look";
    echo $first1 . " " . $second1 . " " . $third1;
    echo "HAHAHAHA";
} else {
    echo "haha";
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
    <form method="post">
        <br>
        <label for="">Nama Depan</label>
        <br>
        <input type="text" name="first1">
        <br>
        <label for="">Nama Tengah</label>
        <br>
        <input type="text" name="second1">
        <br>
        <label for="">Nama Belakang</label>
        <br>
        <input type="text" name="third1">
        <br>
        <br>
        <button type="submit" name="kirim">Kirim</button>
    </form>

</body>

</html>