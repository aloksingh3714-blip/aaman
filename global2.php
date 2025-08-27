<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $x=5;
    $y=10;
function mytest(){
    $GLOBALS['y']=$GLOBALS['X']+$GLOBALS['Y'];
}

myTest();
echo $y;// output 15
?>
</body>
</html>
