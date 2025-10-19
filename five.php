<?php

$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";

$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if(!$conn) {
    die("Connection failed" . mysqli_connect_error());
}

$dataArray = [];

$sql = 'SELECT * FROM use_case';
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

// Assuming $result is the result set from your MySQL query
if ($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $dataArray[$row['uc_id']] = $row;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Display</title>
</head>
<body>

    <h2>Data Display in HTML Table</h2>

    <form method="post" action="four.php"> <!-- Update 'process_form.php' with your actual processing script -->

        <table border="1">
            <tr>
                <th>Use Case Name</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
            <?php
            foreach (array_keys($dataArray) as $indexValue) {
                echo "<tr>";
                if (isset($dataArray[$indexValue])) {
                    $row = $dataArray[$indexValue];
                    // Wrap the content with <a> tags for hyperlinks and use a hidden input to store the value
                    echo "<td><a href='#' onclick=\"document.getElementById('uc_id_{$row['uc_id']}').click(); return false;\">{$row['use_case_name']}</a></td>";
                    echo "<td>{$row['use_case_description']}</td>";
                    echo "<td><input type='submit' id='uc_id_{$row['uc_id']}' name='uc_id' value='{$row['uc_id']}' style='display: none;'></td>";
                } else {
                    echo "<td colspan='3'>No data found for ID $indexValue</td>";
                }
                echo "</tr>";
            }
            ?>
        </table>
        <br></br>
       
</body>
</html>