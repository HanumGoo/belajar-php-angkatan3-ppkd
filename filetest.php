<?php
$openFIleWeb = fopen("webdictionary.txt", "r");


echo fread($openFIleWeb, filesize("webdictionary.txt"));
echo "<br><br><br> test";
echo fgets($openFIleWeb);

fclose($openFIleWeb);

?>