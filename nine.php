<?php
include_once '../query_tests/includes/favorites.inc.php';


$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";

$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if(!$conn) {
    die("Connection failed" . mysqli_connect_error());
}

///////////////////// Use Case

$ucstackFavorites = "
    SELECT fav_name, favorites.fav_id f, favorites_item.uc_id t, use_case_name, favorites.created_at c
    FROM favorites 
    RIGHT JOIN favorites_item 
    ON favorites.fav_id = favorites_item.fav_id
    INNER JOIN use_case
    ON use_case.uc_id = favorites_item.uc_id
    WHERE owner_id = " . $userid . "
    ORDER BY fav_name;";

$result1 = mysqli_query($conn, $ucstackFavorites);
$resultCheck1 = mysqli_num_rows($result1);
/*
if($resultCheck1 > 0) {
  while($row = mysqli_fetch_assoc($result1)) {
    echo $row['c'];
  }
}
*/
list($favID, $favName, $ucID, $ucName, $ucCreateDate) = ucType($result1, $resultCheck1);

function ucType($result1, $resultCheck1)
{
    $favID = [];
    $favName = [];
    $ucID = [];
    $ucName = [];
    $ucCreateDate = [];
    
    if($resultCheck1 > 0) {
        while($row = mysqli_fetch_assoc($result1)) {
            $favID[] = $row['f'];
            $favName[] = $row['fav_name'];
            $ucID[] = $row['t'];
            $ucName[] = $row['use_case_name'];
            $ucCreateDate[] = $row['c'];
        }
    }
    return array($favID, $favName, $ucID, $ucName, $ucCreateDate);
}

$usecaseIDsByFavID = array();
for ($i = 0; $i < count($favID); $i++) {
    $fav = $favName[$i]; 
    $uc = $ucID[$i];
    if (!isset($usecaseIDsByFavID[$fav])) {
        $usecaseIDsByFavID[$fav] = array();
    }
    $usecaseIDsByFavID[$fav][] = $uc;
}

echo '<p><strong>Use Case Lists</strong></p>';
echo '<table>'; // Start the HTML table
echo '<tr>'; // Start a table row for the headers
echo '<th>List Name</th>'; // Header for column1
echo '<th>Use Case Names</th>'; // Header for column2
echo '</tr>'; // End the table row for headers

foreach ($usecaseIDsByFavID as $fav => $ucs) {
    if (!empty(array_filter($ucs, function($uc) { return $uc !== null; }))) {
        echo '<tr>'; // Start a new table row for each $fav
        echo '<td>' . $fav . '</td>'; // Output the value of column1
        echo '<td>'; // Start a new table cell for column2
        foreach ($ucs as $index => $uc) {
            $ucNameToShow = isset($ucName[$index]) ? $ucName[$index] : ''; 
            if ($uc !== null) {
                echo '<a href="' . $uc . '">' . $ucNameToShow . '</a><br>'; // Output the values of column2
            }
        }
        echo '</td>'; // End the table cell for column2
        echo '</tr>'; // End the table row
    }
}

echo '</table>'; // End the HTML table

echo '<br><br>';
