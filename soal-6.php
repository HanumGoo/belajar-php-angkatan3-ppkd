<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        <label for="">Uang Sendiri</label>
        <br>
        <input type="number" step="any" name="uangSendiri">
        <br>
        <label for="">Uang Teman</label>
        <br>
        <input type="number" step="any" name="uangTeman">
        <br>
        <button type=submit step="any" name="kirim">Kirim</button>
    </form>
    <?php
    if (isset($_POST['kirim'])) {
        $u_sendiri = floatval($_POST['uangSendiri']);
        $u_teman = floatval($_POST['uangTeman']);
        $total = $u_sendiri + $u_teman;
        echo "
        <pre>
        Uang Sendiri    : $u_sendiri
        Uang Teman      : $u_teman
        Uang Total      : $total
        </pre>
        ";
    }
    ?>
    <input type="textarea">
</body>

</html>