<?php

if (isset($_POST['kirim'])) {
    echo $_POST['inputer'] . ' is even number : ';
    echo isEvenNumber((int) $_POST['inputer']) ? "true" : "false";
}

function isEvenNumber(int $number)
{
    if ($number % 2 === 0) {
        return true;
    } else {
        return false;
    }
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
        <label for="">Your Number</label>
        <input type="number" name="inputer">
        <button type="submit" name="kirim">check</button>
    </form>
</body>

</html>