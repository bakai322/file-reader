<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <input type="text" name="log" placeholder="Write something...">
        <button type="submit">Wyślij</button>
    </form>
    <?php
    if(isset($_POST['log'])) {
        echo $_POST['log'];
        $chwyt = fopen("log.txt", "a");
        fwrite($chwyt, $_POST['log'] . "\n");
        fclose($chwyt);
    }
   
    $chwyt = fopen("log.txt", "a");
    fwrite($chwyt, $now. ' ' . $_POST['log'] . "\n");
    fclose($chwyt);
    
    $file = fopen("log.txt", "r");
    $content = fread($file, filesize("log.txt"));
    $strings = explode("\n", $content);

    $strings = array_reverse($strings); 
foreach ($strings as $line) {
    if (!empty($line)) {
        echo '<div>' . $line . '</div>';
        
    }
}
    ?>


</body>
</html>