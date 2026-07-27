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