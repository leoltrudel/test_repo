<?php
$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";

$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if(!$conn) {
    die("Connection failed" . mysqli_connect_error());
}

//Queries

$sql = "SELECT * FROM asset_category";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $acID[] = $row['ac_id'];
        $acDesc[] = $row['asset_category_category'];
    }
}

$sql = "SELECT * FROM asset_type ORDER BY asset_type";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $atID[] = $row['at_id'];
        $acMap[] = $row['ac_id'];
        $atDesc[] = $row['asset_type']; 
    }
}

$sql = "SELECT * FROM asset_component ORDER BY component_name";
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $acompMap[] = $row['asset_type_id'];
        $acompDesc[] = $row['component_name'];
    }
}

//Nested Code

foreach ($acID as $key => $id) {
    echo '<input type="checkbox" name="assetCategory[]"><strong>'. $acDesc[$key] . '</strong><br>';
    foreach ($acMap as $mapKey => $mapValue) {
        if ($mapValue == $id) {
            echo '&nbsp;&nbsp;&nbsp;<input type="checkbox" name="assetType[]">' . $atDesc[$mapKey] . '<br>';
            foreach ($acompMap as $compKey => $compValue) {
                if ($compValue == $atID[$mapKey]) {
                    echo '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name="assetComponent[]">' . $acompDesc[$compKey] . '<br>';
                }
            }
        }
    }
}