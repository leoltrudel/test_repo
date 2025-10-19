<?php
include_once '../query_tests/includes/session.inc.php';
include_once '../query_tests/includes/favorites.inc.php';
$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";


/*
//Use Case Dropdown
echo 'Use Case Dropdown<br>';
echo '<select name="usecaseFavoritesList" id="usecaseFavoritesList">';
if (!empty($result1)) {
    $usecaseFavoritesList = techstackArrayDropdown($result1, $resultCheck1);
}

if(!empty($usecaseFavoritesList)) {
    foreach($usecaseFavoritesList as $favorite) {
        echo "<option value='$favorite[1]'>$favorite[0]</option>";
    }
    echo '</select>';
}

echo '<br><br>'; */



//echo '<br><br>';



//echo '<br><br>';



$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed" . mysqli_connect_error());
}
// Fetching all favorite IDs for a specific owner
$favIDAll = "SELECT DISTINCT fav_id FROM favorites WHERE owner_id = 35";
$resultFavIDAll = mysqli_query($conn, $favIDAll);

$allFavsArray = [];

// Store the fav_id into the array
if (!empty($resultFavIDAll)) {
    while ($row = mysqli_fetch_assoc($resultFavIDAll)) {
        $allFavsArray[] = $row['fav_id'];
    }
}

// Create a comma-separated string of all fav_id values
$allFavsArrayString = implode(',', $allFavsArray);

// Fetching fav_ids that meet certain conditions
$favIDType = "SELECT DISTINCT fav_id FROM favorites_item WHERE fav_id IN ($allFavsArrayString) AND uc_id IS NULL";
$resultFavIDType = mysqli_query($conn, $favIDType);

$favIDTypeArray = [];

if (!empty($resultFavIDType)) {
    while ($row = mysqli_fetch_assoc($resultFavIDType)) {
        $favIDTypeArray[] = $row['fav_id'];
    }
}

// Convert the array back to an array of fav_id
$finalUCResult = array_diff($allFavsArray, $favIDTypeArray);

$newfavs = [];

// No need for mysqli_fetch_assoc here as $finalUCResult is an array
if (!empty($finalUCResult)) {
    foreach ($finalUCResult as $fav_id) {
        $newfavs[] = $fav_id;
    }
}

//print_r($newfavs);

$sqlUsecase = "SELECT DISTINCT uc_id, use_case_name FROM use_case ORDER BY use_case_name";
$resultSQLUsecase = mysqli_query($conn, $sqlUsecase);

$sqlTechstack = "SELECT DISTINCT tech_id, techstack_name FROM techstack_name ORDER BY techstack_name";
$resultSQLTechstack = mysqli_query($conn, $sqlTechstack);

$sqlProduct = "SELECT DISTINCT prod_id, product_name FROM product ORDER BY product_name";
$resultSQLProduct = mysqli_query($conn, $sqlProduct);

$sqlVendor = "SELECT DISTINCT com_id, com_name FROM company ORDER BY com_name";
$resultSQLVendor = mysqli_query($conn, $sqlVendor);

$ucID = [];
$ucName = [];

if ($resultSQLUsecase && mysqli_num_rows($resultSQLUsecase) > 0) {
    while ($row = mysqli_fetch_assoc($resultSQLUsecase)) {
        $ucID[] = $row['uc_id'];
        $ucName[] = $row['use_case_name'];
    }
}

$techstackID = [];
$techstackName = [];

if ($resultSQLTechstack && mysqli_num_rows($resultSQLTechstack) > 0) {
    while ($row = mysqli_fetch_assoc($resultSQLTechstack)) {
        $techstackID[] = $row['tech_id'];
        $techstackName[] = $row['techstack_name'];
    }
}

$productID = [];
$productName = [];

if ($resultSQLProduct && mysqli_num_rows($resultSQLProduct) > 0) {
    while ($row = mysqli_fetch_assoc($resultSQLProduct)) {
        $productID[] = $row['prod_id'];
        $productName[] = $row['product_name'];
    }
}

$vendorID = [];
$vendorName = [];

if ($resultSQLVendor && mysqli_num_rows($resultSQLVendor) > 0) {
    while ($row = mysqli_fetch_assoc($resultSQLVendor)) {
        $vendorID[] = $row['com_id'];
        $vendorName[] = $row['com_name'];
    }
}

function listSelectionDropdown($resultSQL, $resultCheckSQL)
{
    $list = [];
    if ($resultCheckSQL > 0) {
        while ($row = mysqli_fetch_assoc($resultSQL)) {
            $list[] = [$row['fav_id'], $row['fav_name']];
        }
    }
    return $list;
}

$sqlMinusListUC = "SELECT DISTINCT fav_id FROM favorites_item WHERE uc_id IS NULL";
$sqlMinusListTech = "SELECT DISTINCT fav_id FROM favorites_item WHERE tech_id IS NULL";
$sqlMinusListProd = "SELECT DISTINCT fav_id FROM favorites_item WHERE product_id IS NULL";
$sqlMinusListVend = "SELECT DISTINCT fav_id FROM favorites_item WHERE vendor_id IS NULL";

$resultSQLMinusListUC = mysqli_query($conn, $sqlMinusListUC);
if (!empty($resultSQLMinusListUC)) {
    while ($row = mysqli_fetch_assoc($resultSQLMinusListUC)) {
        $ucMinusList[] = $row['fav_id'];
    }
}

$resultSQLMinusListTech = mysqli_query($conn, $sqlMinusListTech);
if (!empty($resultSQLMinusListTech)) {
    while ($row = mysqli_fetch_assoc($resultSQLMinusListTech)) {
        $techMinusList[] = $row['fav_id'];
    }
}

$resultSQLMinusListProd = mysqli_query($conn, $sqlMinusListProd);
if (!empty($resultSQLMinusListProd)) {
    while ($row = mysqli_fetch_assoc($resultSQLMinusListProd)) {
        $prodMinusList[] = $row['fav_id'];
    }
}

$resultSQLMinusListVend = mysqli_query($conn, $sqlMinusListVend);
if (!empty($resultSQLMinusListVend)) {
    while ($row = mysqli_fetch_assoc($resultSQLMinusListVend)) {
        $vendMinusList[] = $row['fav_id'];
    }
}

//$ucListRefine = array_intersect();

/*
print_r($ucMinusList);
print_r($techMinusList);
print_r($prodMinusList);
print_r($vendMinusList);
*/
$sqlList = "SELECT DISTINCT fav_name, fav_id 
    FROM favorites 
    WHERE favorites.owner_id = 35";
$resultSQL = mysqli_query($conn, $sqlList);
$resultCheckSQL = mysqli_num_rows($resultSQL);

// Create a switch statement here too
// Do this by creating four queries that can be subtracted from the $listVariable value
$listVariable = listSelectionDropdown($resultSQL, $resultCheckSQL);

$listTypeArray = ["Use Cases", "Techstacks", "Products", "Vendors"];

echo '<h4>Populate List</h4>';
//echo '<form action="sixteen.php" method="post" name="populateList" id="populateList">';
// Initialize selected values to maintain across submissions
$selectedTypeValue = isset($_POST['selectListType']) ? $_POST['selectListType'] : null;
$selectedListValue = isset($_POST['selectList1']) ? $_POST['selectList1'] : null;
$selectedDropdownValue = isset($_POST['useCaseDropdown']) ? $_POST['useCaseDropdown'] : (
    isset($_POST['techstackDropdown']) ? $_POST['techstackDropdown'] : (
        isset($_POST['productDropdown']) ? $_POST['productDropdown'] : (
            isset($_POST['vendorDropdown']) ? $_POST['vendorDropdown'] : null
        )
    )
);
//echo '</form>';
echo '<form action="#" method="post">';

// First Dropdown
echo '<label for="selectListType">What Kind of Items Would You Like To Add?</label><br>';
echo '<select name="selectListType" id="selectListType">';
echo '<option value="" disabled ' . ($selectedTypeValue ? '' : 'selected') . '>Select One...</option>';
foreach ($listTypeArray as $type) {
    $selected = ($selectedTypeValue === $type) ? 'selected' : '';
    echo "<option value='{$type}' {$selected}>{$type}</option>";
}
echo '</select>';

if ($selectedTypeValue) {
    echo '<br><br>';
    echo '<label for="selectList1">Which List Would You Like To Add Them To?</label><br>';
    echo '<select name="selectList1" id="selectList1">';

    switch ($selectedTypeValue) {
        case 'Use Cases':
            // Use Case dropdown
            echo '<option value="" disabled ' . ($selectedListValue ? '' : 'selected') . '>Select One...</option>';
            if (!empty($result1)) {
                $usecaseFavoritesList = techstackArrayDropdown($result1, $resultCheck1);
            }

            if (!empty($usecaseFavoritesList)) {
                foreach ($usecaseFavoritesList as $favorite) {
                    $selected = ($selectedListValue == $favorite[1]) ? 'selected' : '';
                    echo "<option value='{$favorite[1]}' {$selected}>{$favorite[0]}</option>";
                }
            }
            break;

        case 'Techstacks':
            // Techstack dropdown
            echo '<option value="" disabled ' . ($selectedListValue ? '' : 'selected') . '>Select One...</option>';
            if (!empty($result2)) {
                $techstackFavoritesList = techstackArrayDropdown($result2, $resultCheck2);
            }

            if (!empty($techstackFavoritesList)) {
                foreach ($techstackFavoritesList as $favorite) {
                    $selected = ($selectedListValue == $favorite[1]) ? 'selected' : '';
                    echo "<option value='{$favorite[1]}' {$selected}>{$favorite[0]}</option>";
                }
            }
            break;

        case 'Products':
            // Product dropdown
            echo '<option value="" disabled ' . ($selectedListValue ? '' : 'selected') . '>Select One...</option>';
            if (!empty($result4)) {
                $productFavoritesList = vendorArrayDropdown($result4, $resultCheck4);
            }

            if (!empty($productFavoritesList)) {
                foreach ($productFavoritesList as $favorite) {
                    $selected = ($selectedListValue == $favorite[1]) ? 'selected' : '';
                    echo "<option value='{$favorite[1]}' {$selected}>{$favorite[0]}</option>";
                }
            }
            break;

        case 'Vendors':
            // Vendor dropdown
            echo '<option value="" disabled ' . ($selectedListValue ? '' : 'selected') . '>Select One...</option>';
            if (!empty($result3)) {
                $vendorFavoritesList = vendorArrayDropdown($result3, $resultCheck3);
            }

            if (!empty($vendorFavoritesList)) {
                foreach ($vendorFavoritesList as $favorite) {
                    $selected = ($selectedListValue == $favorite[1]) ? 'selected' : '';
                    echo "<option value='{$favorite[1]}' {$selected}>{$favorite[0]}</option>";
                }
            }
            break;

        default:
            echo '<option value="" disabled>No options available</option>';
            break;
    }
    echo '</select>';
}

//print_r($listVariable);


if ($selectedListValue) {
    echo '<br><br>';

    // Function to generate dropdowns
    function generateDropdown($idArray, $nameArray, $label, $dropdownName, $selectedValue)
    {
        echo '<label for="' . htmlspecialchars($dropdownName) . '">Choose a ' . htmlspecialchars($label) . '</label><br>';
        echo '<select name="' . htmlspecialchars($dropdownName) . '" id="' . htmlspecialchars($dropdownName) . '">';
        echo '<option value="" disabled ' . ($selectedValue ? '' : 'selected') . '>Select a ' . htmlspecialchars($label) . '...</option>';
        for ($i = 0; $i < count($idArray); $i++) {
            $selected = ($selectedValue == $idArray[$i]) ? 'selected' : ''; // Preserve selected value
            echo '<option value="' . htmlspecialchars($idArray[$i]) . '" ' . $selected . '>' . htmlspecialchars($nameArray[$i]) . '</option>';
        }
        echo '</select>';
    }

    // Generate the appropriate dropdown based on the selected type
    switch ($selectedTypeValue) {
        case 'Use Cases':
            if (!empty($ucID)) {
                generateDropdown($ucID, $ucName, 'Use Case', 'useCaseDropdown', $selectedDropdownValue);

                // Execute additional code when the Submit button is clicked
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['useCaseDropdown'])) {
                    $techIds = [$_POST['useCaseDropdown']]; // In case of multiple selections, this can be an array
                    foreach ($techIds as $tid) {
                        $chkQ = "SELECT * FROM favorites_item 
                                 WHERE fav_id = $selectedListValue AND uc_id = $tid";
                        $res = mysqli_query($conn, $chkQ);
                        if (empty(mysqli_fetch_assoc($res))) {
                            $insQ = "INSERT INTO favorites_item (fav_id, uc_id, created_by) 
                                     VALUES ($selectedListValue, $tid, $userid);";
                            mysqli_query($conn, $insQ);

                            $sqlList = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) 
                                        VALUES ($selectedListValue, $userid, $userid)";
                            $result = mysqli_query($conn, $sqlList);

                            $jfu_idRecall = "SELECT MAX(jfu_id) AS max_jfu_id 
                                             FROM join_favorites_user 
                                             WHERE adder_id = $userid";
                            $jfuresult = mysqli_query($conn, $jfu_idRecall);
                            if ($jfuresult) {
                                $row = mysqli_fetch_assoc($jfuresult);
                                $jfuid = $row['max_jfu_id'];
                            }
                            $jfuid = intval($jfuid);
                            $adderSQL = "INSERT INTO j_join_favorites_user_adder (jfu_id, adder_id) 
                                         VALUES ($jfuid, $userid)";
                            mysqli_query($conn, $adderSQL);
                        }
                    }
                } else {
                    echo "Nothing selected to add to favorite list.";
                }
            } else {
                echo '<p>No Use Cases available.</p>';
            }
            break;

        case 'Techstacks':
            if (!empty($techstackID)) {
                generateDropdown($techstackID, $techstackName, 'Techstack', 'techstackDropdown', $selectedDropdownValue);

                // Execute additional code when the Submit button is clicked
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['techstackDropdown'])) {
                    $techIds = [$_POST['techstackDropdown']]; // In case of multiple selections, this can be an array
                    foreach ($techIds as $tid) {
                        $chkQ = "SELECT * FROM favorites_item 
                                 WHERE fav_id = $selectedListValue AND tech_id = $tid";
                        $res = mysqli_query($conn, $chkQ);
                        if (empty(mysqli_fetch_assoc($res))) {
                            $insQ = "INSERT INTO favorites_item (fav_id, tech_id, created_by) 
                                     VALUES ($selectedListValue, $tid, $userid);";
                            mysqli_query($conn, $insQ);

                            $sqlList = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) 
                                        VALUES ($selectedListValue, $userid, $userid)";
                            $result = mysqli_query($conn, $sqlList);

                            $jfu_idRecall = "SELECT MAX(jfu_id) AS max_jfu_id 
                                             FROM join_favorites_user 
                                             WHERE adder_id = $userid";
                            $jfuresult = mysqli_query($conn, $jfu_idRecall);
                            if ($jfuresult) {
                                $row = mysqli_fetch_assoc($jfuresult);
                                $jfuid = $row['max_jfu_id'];
                            }
                            $jfuid = intval($jfuid);
                            $adderSQL = "INSERT INTO j_join_favorites_user_adder (jfu_id, adder_id) 
                                         VALUES ($jfuid, $userid)";
                            mysqli_query($conn, $adderSQL);
                        }
                    }
                } else {
                    echo "Nothing selected to add to favorite list.";
                }
            } else {
                echo '<p>No Techstacks available.</p>';
            }
            break;

        case 'Products':
            if (!empty($productID)) {
                generateDropdown($productID, $productName, 'Product', 'productDropdown', $selectedDropdownValue);

                // Execute additional code when the Submit button is clicked
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['productDropdown'])) {
                    $techIds = [$_POST['productDropdown']]; // In case of multiple selections, this can be an array
                    foreach ($techIds as $tid) {
                        $chkQ = "SELECT * FROM favorites_item 
                                 WHERE fav_id = $selectedListValue AND product_id = $tid";
                        $res = mysqli_query($conn, $chkQ);
                        if (empty(mysqli_fetch_assoc($res))) {
                            $insQ = "INSERT INTO favorites_item (fav_id, product_id, created_by) 
                                     VALUES ($selectedListValue, $tid, $userid);";
                            mysqli_query($conn, $insQ);

                            $sqlList = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) 
                                        VALUES ($selectedListValue, $userid, $userid)";
                            $result = mysqli_query($conn, $sqlList);

                            $jfu_idRecall = "SELECT MAX(jfu_id) AS max_jfu_id 
                                             FROM join_favorites_user 
                                             WHERE adder_id = $userid";
                            $jfuresult = mysqli_query($conn, $jfu_idRecall);
                            if ($jfuresult) {
                                $row = mysqli_fetch_assoc($jfuresult);
                                $jfuid = $row['max_jfu_id'];
                            }
                            $jfuid = intval($jfuid);
                            $adderSQL = "INSERT INTO j_join_favorites_user_adder (jfu_id, adder_id) 
                                         VALUES ($jfuid, $userid)";
                            mysqli_query($conn, $adderSQL);
                        }
                    }
                } else {
                    echo "Nothing selected to add to favorite list.";
                }
            } else {
                echo '<p>No Products available.</p>';
            }
            break;

        case 'Vendors':
            if (!empty($vendorID)) {
                generateDropdown($vendorID, $vendorName, 'Vendor', 'vendorDropdown', $selectedDropdownValue);

                // Execute additional code when the Submit button is clicked
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['vendorDropdown'])) {
                    $vendIds = [$_POST['vendorDropdown']]; // In case of multiple selections, this can be an array
                    foreach ($vendIds as $vid) {
                        $chkQ = "SELECT * FROM favorites_item 
                                 WHERE fav_id = $selectedListValue AND vendor_id = $vid";
                        $res = mysqli_query($conn, $chkQ);
                        if (empty(mysqli_fetch_assoc($res))) {
                            $insQ = "INSERT INTO favorites_item (fav_id, vendor_id, created_by) 
                                     VALUES ($selectedListValue, $vid, $userid);";
                            mysqli_query($conn, $insQ);

                            $sqlList = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) 
                                        VALUES ($selectedListValue, $userid, $userid)";
                            $result = mysqli_query($conn, $sqlList);

                            $jfu_idRecall = "SELECT MAX(jfu_id) AS max_jfu_id 
                                             FROM join_favorites_user 
                                             WHERE adder_id = $userid";
                            $jfuresult = mysqli_query($conn, $jfu_idRecall);
                            if ($jfuresult) {
                                $row = mysqli_fetch_assoc($jfuresult);
                                $jfuid = $row['max_jfu_id'];
                            }
                            $jfuid = intval($jfuid);
                            $adderSQL = "INSERT INTO j_join_favorites_user_adder (jfu_id, adder_id) 
                                         VALUES ($jfuid, $userid)";
                            mysqli_query($conn, $adderSQL);
                        }
                    }
                } else {
                    echo "Nothing selected to add to favorite list.";
                }
            } else {
                echo '<p>No Vendors available.</p>';
            }
            break;

        default:
            echo '<p>Please select a valid dropdown type.</p>';
            break;
    }
}

echo '<br><br>';
echo '<button type="submit">Submit</button>';
echo '<button type="button" onclick="clearForm()">New Search</button>';
echo '</form>';
echo '<script type="text/javascript">
    function clearForm() {
        // Reset the form
        document.querySelector("form").reset();

        // Remove the query string from the URL
        if (window.location.href.includes("#")) {
            // Replace the URL without the hash
            window.history.replaceState(null, null, window.location.pathname);

            // Refresh the page after clearing the hash
            window.location.reload();
        } else {
            // If no hash, just refresh the page
            window.location.reload();
        }
    }
</script>';





////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

/*

    if (isset($_POST['submitQuery'])) {
        // Sample list of strings to search from
        $items = [
            "apple",
            "application",
            "pineapple",
            "grape",
            "banana",
            "peach",
            "grapefruit",
            "plum",
            "strawberry",
            "orange"
        ];

        // Get the search query from the form
        $searchQuery = trim($_POST['searchQuery']);

        // Define a function to perform the fuzzy search
        function fuzzySearch($searchQuery, $items) {
            // Initialize an empty array to store results with their distances
            $results = [];

            // Iterate through each item in the list
            foreach ($items as $item) {
                // Calculate the Levenshtein distance between the search query and the current item
                $distance = levenshtein($searchQuery, $item);
                
                // Store the item and its distance in the results array
                $results[] = [
                    'item' => $item,
                    'distance' => $distance
                ];
            }

            // Sort the results by distance in ascending order
            usort($results, function($a, $b) {
                return $a['distance'] - $b['distance'];
            });

            // Return the sorted results
            return $results;
        }

        // Perform the fuzzy search
        $searchResults = fuzzySearch($searchQuery, $items);

        // Output the results
        if (!empty($searchResults)) {
            echo "<h3>Search results for '$searchQuery':</h3>";
            echo "<ul>";
            foreach ($searchResults as $result) {
                if ($result['distance'] < 3) {
                    echo "<li>Item: " . $result['item'] . " (Distance: " . $result['distance'] . ")</li>";
                }
            }
            echo "</ul>";
        } else {
            echo "<p>No results found.</p>";
        }
    } */
?>

<!DOCTYPE html> <!--
<html>
<head>
    <title>Fuzzy Search Example</title>
    <style>
        /* Style the input box and button */
        .search-container {
            margin: 20px;
            max-width: 400px;
        }
        input[type="text"] {
            width: 300px; /* Set the width of the input box */
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .results {
            margin-top: 20px;
        }
    </style>
</head>
<body> 

<div class="search-container">
    <h2>Fuzzy Search</h2>
    // HTML form for input 
    <form method="post" action="">
        <input type="text" name="searchQuery" placeholder="Enter search term" required>
        <button type="submit" name="submitQuery">Search</button>
    </form>
</div>

<div class="results">
</div>

</body>
</html>-->

<?php
/*
$userid = 33;
//$selectedUserID = 32;

$sql = "SELECT favorites_item.uc_id 
FROM favorites_item
WHERE uc_id IS NOT NULL";
*/
/*
$sql = "SELECT join_favorites_user.user_id userID,
    join_favorites_user.fav_id listIDUC,
    favorites_item.vendor_id,
    favorites.fav_name favName
    FROM favorites_item
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN join_favorites_user
    ON favorites.fav_id = join_favorites_user.fav_id
    WHERE join_favorites_user.user_id 
    IN (" . $userid . ")
    ORDER BY favorites.fav_name";
*/
/*
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$array = [];
if ($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $array[] = $row['uc_id'];
    }
}

var_dump($array); */

/*
if (isset($_GET['id'])) {
    $idValue = $_GET['id'];
}

$sql7 = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) VALUES (105, $selectedUserID, $userid)";
mysqli_query($conn, $sql7);
$sql8 = "SELECT MAX(join_favorites_user.jfu_id) AS jfu_id FROM join_favorites_user WHERE adder_id = $userid";
$result = mysqli_query($conn, $sql8);
while ($row = mysqli_fetch_assoc($result)) {
    $jfu_id = $row['jfu_id'];
}
$sql9 = "INSERT INTO j_join_favorites_user_adder (jfu_id, adder_id) VALUES ('$jfu_id', $userid)";
mysqli_query($conn, $sql9);

*/

/*
$sql = "SELECT DISTINCT tech_id
AS csv_values
FROM techstack_name 
RIGHT JOIN join_techstack_name_component_instantiation 
ON join_techstack_name_component_instantiation.tech_name_id = techstack_name.tech_id 
RIGHT JOIN join_use_case_techstack_name_inst 
ON join_use_case_techstack_name_inst.join_tnci_id = join_techstack_name_component_instantiation.join_tnci_id 
RIGHT JOIN use_case 
ON use_case.uc_id = join_use_case_techstack_name_inst.use_case_id 
WHERE uc_id = {$idValue}";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $techIDArray[] = $row['csv_values'];
    }
}

$techIDArray = implode(',', $techIDArray);

// This gets the tech_id, based on the uc_id in the query string. It also gets the techstack_name and verified columns. 
$sql = "SELECT tech_id, 
GROUP_CONCAT(DISTINCT CONCAT(verified.status, '<br>') 
ORDER BY verified.status SEPARATOR '') 
AS csv_values
FROM verified
RIGHT JOIN techstack_name
ON techstack_name.verified = verified.verified_id  
RIGHT JOIN join_techstack_name_component_instantiation 
ON join_techstack_name_component_instantiation.tech_name_id = techstack_name.tech_id 
RIGHT JOIN join_use_case_techstack_name_inst 
ON join_use_case_techstack_name_inst.join_tnci_id = join_techstack_name_component_instantiation.join_tnci_id 
RIGHT JOIN use_case 
ON use_case.uc_id = join_use_case_techstack_name_inst.use_case_id 
WHERE tech_id 
IN (" . $techIDArray . ")
GROUP BY tech_id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    $status[] = $row['csv_values'].'<br>';
}

$sql = "SELECT DISTINCT verified, techstack_name 
FROM techstack_name 
RIGHT JOIN join_techstack_name_component_instantiation 
ON join_techstack_name_component_instantiation.tech_name_id = techstack_name.tech_id 
RIGHT JOIN join_use_case_techstack_name_inst 
ON join_use_case_techstack_name_inst.join_tnci_id = join_techstack_name_component_instantiation.join_tnci_id 
RIGHT JOIN use_case 
ON use_case.uc_id = join_use_case_techstack_name_inst.use_case_id 
WHERE uc_id = {$idValue}";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    $techstackName[] = $row['techstack_name'].'<br><br>';
}

echo '<br>';

$sql = "SELECT tech_id, 
GROUP_CONCAT(DISTINCT CONCAT(component_name, '<br>') 
ORDER BY component_name SEPARATOR '') 
AS csv_values
FROM techstack_component
RIGHT JOIN join_techstack_component_instantiation
ON join_techstack_component_instantiation.tech_comp_id = techstack_component.tech_component_id
RIGHT JOIN join_techstack_name_component_instantiation
ON join_techstack_name_component_instantiation.tech_comp_inst_id = join_techstack_component_instantiation.join_tech_comp_inst
RIGHT JOIN techstack_name
ON techstack_name.tech_id = join_techstack_name_component_instantiation.tech_name_id
WHERE tech_id 
IN (" . $techIDArray . ")
GROUP BY tech_id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    $techstackLayer[] = $row['csv_values'].'<br>';
}

$sql = "SELECT tech_id, 
GROUP_CONCAT(DISTINCT CONCAT(instantiation_name, '<br>') 
ORDER BY instantiation_name SEPARATOR '') 
AS csv_values
FROM instantiation
RIGHT JOIN join_techstack_component_instantiation
ON join_techstack_component_instantiation.inst_id = instantiation.inst_id
RIGHT JOIN join_techstack_name_component_instantiation
ON join_techstack_name_component_instantiation.tech_comp_inst_id = join_techstack_component_instantiation.join_tech_comp_inst
RIGHT JOIN techstack_name
ON techstack_name.tech_id = join_techstack_name_component_instantiation.tech_name_id
WHERE tech_id 
IN (" . $techIDArray . ")
GROUP BY tech_id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    $layerFeatures[] = $row['csv_values'].'<br>';
}

$sql = "SELECT tech_id, 
GROUP_CONCAT(DISTINCT CONCAT(com_name, '<br>') 
ORDER BY com_name SEPARATOR '') 
AS csv_values
FROM company
RIGHT JOIN join_product_company
ON join_product_company.company_id = company.com_id
RIGHT JOIN product
ON product.prod_id = join_product_company.product_id
RIGHT JOIN join_techstack_component_product
ON join_techstack_component_product.product_id = product.prod_id
RIGHT JOIN join_techstack_name_component_product
ON join_techstack_name_component_product.tech_comp_prod_id = join_techstack_component_product.join_tech_comp_prod_id
RIGHT JOIN techstack_name
ON techstack_name.tech_id = join_techstack_name_component_product.tech_name_id
WHERE tech_id 
IN (" . $techIDArray . ")
GROUP BY tech_id";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    $vendor[] = $row['csv_values'].'<br>';
}

$sql = "SELECT tech_id, 
GROUP_CONCAT(DISTINCT CONCAT(product_name, '<br>') 
ORDER BY product_name SEPARATOR '') 
AS csv_values
FROM product
RIGHT JOIN join_product_company
ON product.prod_id = join_product_company.product_id
RIGHT JOIN join_techstack_component_product
ON join_techstack_component_product.product_id = product.prod_id
RIGHT JOIN join_techstack_name_component_product
ON join_techstack_name_component_product.tech_comp_prod_id = join_techstack_component_product.join_tech_comp_prod_id
RIGHT JOIN techstack_name
ON techstack_name.tech_id = join_techstack_name_component_product.tech_name_id
WHERE tech_id 
IN (" . $techIDArray . ")
GROUP BY tech_id;";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    $products[] = $row['csv_values'].'<br>';
}

$sql = "SELECT tech_id, 
GROUP_CONCAT(DISTINCT CONCAT(product_description, '<br>') 
ORDER BY product_description SEPARATOR '') 
AS csv_values
FROM product
RIGHT JOIN join_product_company
ON product.prod_id = join_product_company.product_id
RIGHT JOIN join_techstack_component_product
ON join_techstack_component_product.product_id = product.prod_id
RIGHT JOIN join_techstack_name_component_product
ON join_techstack_name_component_product.tech_comp_prod_id = join_techstack_component_product.join_tech_comp_prod_id
RIGHT JOIN techstack_name
ON techstack_name.tech_id = join_techstack_name_component_product.tech_name_id
WHERE tech_id 
IN (" . $techIDArray . ")
GROUP BY tech_id;";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)) {
    $prodDesc[] = $row['csv_values'].'<br>';
}




echo "<b>Status: </b>".'<br>';
echo "<b>Techstack Name: </b>".'<br>';
echo "<b>Techstack Layer: </b>".'<br>';
echo "<b>Techstack Layer Features: </b>".'<br>';
echo "<b>Vendor(s): </b>".'<br>';
echo "<b>Product(s): </b>".'<br>';
echo "<b>Product Description(s): </b>".'<br>';

echo '<br><br>';

foreach($status as $row) {
    echo $row;
}

foreach($techstackName as $row) {
    echo $row;
}

foreach($techstackLayer as $row) {
    echo $row;
}

foreach($layerFeatures as $row) {
    echo $row;
}

foreach($vendor as $row) {
    echo $row;
}

foreach($products as $row) {
    echo $row;
}

foreach($prodDesc as $row) {
    echo $row;
}

*/