<?php
include 'classes/somename.class.php';
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <title>Sandbox</title>
</head>
<body>
    <header>Header</header>
    <form action="includes/somename.class.php" method="post">
        <label for="Input1">Input 1<label>
        <input type="textbox" title="Input Data 1" name="box1" placeholder="Input 1"></br>
        <label for="Input1">Input 2<label>
        <input type="textbox" title="Input Data 2" name="box2" placeholder="Input 2"></br>
        <label for="Input1">Input 3<label>
        <input type="textbox" title="Input Data 3" name="box3" placeholder="Input 3"></br>
        <label for="Input1">Input 4<label>
        <input type="textbox" title="Input Data 4" name="box4" placeholder="Input 4"></br>
        <input type="button" name="submit" value="Submit">
        </input>
    </form>
</body>