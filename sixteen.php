<?php
include_once '../query_tests/includes/session.inc.php';
$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";

$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed" . mysqli_connect_error());
}







/*
$favorites = array(1 => array(1, 2, 3), "favorites 2", "favorites 3", "favorites 4", "favorites 5", "favorites 6", "favorites 7");
$second = array(array("funky", "jam", 69, "dude"), array(1, 2, 3, 4), "new 2", "new 3", "new 4", "new 5", "new 6", "new 7");


//$newArray = array_keys($favorites);
//var_dump($favorites);

foreach ($second as $key => $value) {
    if (is_array($value)) {
        foreach ($value as $nestedValue) {
            if (is_array($nestedValue)) {
                foreach ($nestedValue as $innerNestedValue) {
                    echo $innerNestedValue . '<br>';
                }
            } else {
                echo $nestedValue . '<br>';
            }
        }
    } else {
        echo $value . '<br>';
    }
}
*/

?>

<!--
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dropdown Menu</title>
</head>
<body>

<form action="#" method="post">
    <label for="favorites">Add to Favorites:</label><br>
    <select name="favorites" id="favorites">
        <?php /*
      
        $favorites = array("Select a List...", "favorites 1", "favorites 2", "favorites 3", "favorites 4", "favorites 5", "favorites 6", "favorites 7");

        foreach ($favorites as $favorite) {
            echo "<option value='$favorite'>$favorite</option>";
        }
    */    ?>
    </select>
    <div>
        <input type="submit" value="Save">
        <input type="button" value="Create New List" onclick="createNewList()">
    </div>
</form>

<script>
    // JavaScript function for handling the "Create New List" button click
    function createNewList() {
        alert("Functionality to create a new list goes here!");
        // Add your code to handle the "Create New List" button click
    }
</script>

</body>
</html>

-->

<!--<button type ="submit" name="submit" value="addFavorite">Add to Favorites</button><button type ="submit" name="submitList" value="createList">Create New List</button>-->