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

///////////////////// Techstacks

$techstackFavorites = "
    SELECT fav_name, favorites.fav_id f, favorites_item.tech_id t, techstack_name
    FROM favorites 
    RIGHT JOIN favorites_item 
    ON favorites.fav_id = favorites_item.fav_id
    INNER JOIN techstack_name
    ON techstack_name.tech_id = favorites_item.tech_id
    WHERE owner_id = " . $userid . "
    ORDER BY fav_name;";

$result1 = mysqli_query($conn, $techstackFavorites);
$resultCheck1 = mysqli_num_rows($result1);

list($favID, $favName, $techID, $techName) = listType($result1, $resultCheck1);

function listType($result1, $resultCheck1)
{
    $favID = [];
    $favName = [];
    $techID = [];
    $techName = [];
    
    if($resultCheck1 > 0) {
        while($row = mysqli_fetch_assoc($result1)) {
            $favID[] = $row['f'];
            $favName[] = $row['fav_name'];
            $techID[] = $row['t'];
            $techName[] = $row['techstack_name'];
        }
    }
    return array($favID, $favName, $techID, $techName);
}

$techIDsByFavID = array();
for ($i = 0; $i < count($favID); $i++) {
    $fav = $favName[$i]; 
    $tech = $techID[$i];
    if (!isset($techIDsByFavID[$fav])) {
        $techIDsByFavID[$fav] = array();
    }
    $techIDsByFavID[$fav][] = $tech;
}

foreach ($techIDsByFavID as $fav => $techs) {
    if (!empty(array_filter($techs, function($tech) { return $tech !== null; }))) {
        echo $fav . '<br>'; 
        foreach ($techs as $index => $tech) {
            $techNameToShow = isset($techName[$index]) ? $techName[$index] : ''; 
            if ($tech !== null) {
                echo '<a href="' . $tech . '">' . $techNameToShow . '</a><br>';
            }
        }
        echo '<br>'; 
    }
}

