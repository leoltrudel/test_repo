<?php
include_once '../query_tests/includes/header.inc.php';
include_once '../query_tests/includes/favorites.inc.php';
echo '<form action="#" method="post">';
?>

<head>
    <style>
        .font-bold {
            font-weight: bold !important;
        }

        .font-not-bold {
            text-decoration: line-through;
        }

        .right-side {
            max-width: 800px;
            /* Set the maximum width */
            height: 100vh;
            /* This will be overridden by JavaScript to ensure it's exactly the height of the screen */
            overflow-y: auto;
            /* Enable vertical scrolling */
            overflow-x: hidden;
            /* Hide horizontal scrollbar */
            padding: 10px;
            border: 1px solid #ccc;
            /* Optional: to better see the div boundaries */
            box-sizing: border-box;
            /* Ensure padding and border are included in the height calculation */
            background-color: #f9f9f9;
            /* Optional: add background color */
        }
    </style>

</head>
<?php

echo '<br><br>';

// PHP logic to handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['addUserToList'])) {
        if (!empty($_POST['userFavoritesListUC']) && !empty($_POST['selectList'])) {
            // Process each selected user and list
            foreach ($_POST['userFavoritesListUC'] as $selectedUserID) {
                foreach ($_POST['selectList'] as $selectedFavID) {

                    // SQL insert statements
                    $sql7 = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) VALUES ($selectedFavID, $selectedUserID, $userid)";
                    mysqli_query($conn, $sql7);
                    $sql8 = "SELECT MAX(join_favorites_user.jfu_id) AS jfu_id FROM join_favorites_user WHERE adder_id = $userid";
                    $result = mysqli_query($conn, $sql8);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $jfu_id = $row['jfu_id'];
                    }
                    $sql9 = "INSERT INTO j_join_favorites_user_adder (jfu_id, adder_id) VALUES ('$jfu_id', $userid)";
                    mysqli_query($conn, $sql9);
                }
            }
        }
        header("Location: " . $_SERVER['PHP_SELF'] . '#');
        exit();
    }
    if (isset($_POST['removeUserFromList'])) {
        if (!empty($_POST['userFavoritesListUC']) && !empty($_POST['selectList'])) {
            // Process each selected user and list
            foreach ($_POST['userFavoritesListUC'] as $selectedUserID) {
                foreach ($_POST['selectList'] as $selectedFavID) {
                    $sql8 = "SELECT jfu_id FROM join_favorites_user WHERE fav_id = $selectedFavID AND user_id = $selectedUserID AND adder_id = $userid";
                    $result = mysqli_query($conn, $sql8);
                    while ($row = mysqli_fetch_assoc($result)) {
                        $jfu_id = $row['jfu_id'];
                        $sql9 = "DELETE FROM j_join_favorites_user_adder WHERE jfu_id = '$jfu_id' AND adder_id = $userid";
                        mysqli_query($conn, $sql9);
                    }
                    $sql7 = "DELETE FROM join_favorites_user WHERE fav_id = $selectedFavID AND user_id = $selectedUserID AND adder_id = $userid";
                    mysqli_query($conn, $sql7);
                }
            }
        }
        header("Location: " . $_SERVER['PHP_SELF'] . '#');
        exit();
    }
}


// Query objective
// Display lists that the user has access to
// This will require access to the grp or favorites table...figure that out next
// Two places to look for this info:
// The visual display of the database
// The favorites.php file (and related files) to see how those queries were structured
// favorites_item --> user --> join_user_grp
// OR
// join_use_case_user --> user --> join_user_group WHERE grp_id = (group ID(s) associated with user's session ID)
// OR
// join_favorites_user --> user --> favorites_item --> use_case
// This is done
// Now all you need to do is add in a WHERE statement that selects for the userid in 
// COMPLETE

// NEXT STEPS
// DONE Insert 'Created By' for each list 
// DONE Insert 'Created On' for each list 
// Insert 'Shared By' for each list
// Consider creating a 'Shared On' entry
// DONE Create 'Add / Remove User' module (visible only to list Admin)
// DONE Add 'Existing Users' into the tables
// Create Use Case Counter for each Use Case
// Make Techstack, Product, and Vendor Plural for each table where there is more than one
// DONE Make tables even
// DONE Make background color even
// DONE Make table backgrounds a different color from the overall background
// DONE Make List Headers Bigger
//

// Existing Users
$sql = "SELECT join_favorites_user.user_id userID,
join_favorites_user.fav_id listIDUC,
favorites_item.tech_id techID,
favorites.fav_name favName
FROM favorites_item
INNER JOIN favorites
ON favorites_item.fav_id = favorites.fav_id
INNER JOIN join_favorites_user
ON favorites.fav_id = join_favorites_user.fav_id
WHERE join_favorites_user.user_id 
IN (" . $userid . ")
AND favorites_item.uc_id IS NOT NULL
ORDER BY favName";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

//var_dump($resultCheck); THIS IS CORRECT

if ($resultCheck > 0) {
    $listIDUC = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $listIDUC[] = $row['listIDUC'] . '<br>';
    }
    $listIDUC = array_unique($listIDUC);
    $listIDUC = array_values($listIDUC);
}
//print_r($listIDUC); // THIS IS CORRECT
echo '<br>';

//var_dump($listIDUC);
//echo $userid;
if (!empty($listIDUC)) {
    $listIDUCCleaned = array_map(function ($value) {
        return str_replace('<br>', '', $value);
    }, $listIDUC);

    $listIDUCString = implode(',', $listIDUCCleaned);
    //print_r($listIDUCString);

    $sql = "SELECT favorites.fav_id,
    GROUP_CONCAT(DISTINCT CONCAT(join_favorites_user.user_id, '<br>')
    ORDER BY join_favorites_user.user_id SEPARATOR '') AS existingUsersUC
    FROM favorites_item
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN join_favorites_user
    ON favorites_item.fav_id = join_favorites_user.fav_id
    WHERE favorites.fav_id IN ($listIDUCString)
    GROUP BY favorites.fav_id";

    $result = mysqli_query($conn, $sql);
    $resultCheck10 = mysqli_num_rows($result);
    $techIDsByFavID = array();

    if ($resultCheck10 > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $existingUsersUC[] = $row['existingUsersUC'];
            $techIDsByFavID[] = $row['fav_id'];
        }
    }
    /*
    echo '<br>';
    print_r($existingUsersUC); 
    echo '<br>'; 
    print_r($techIDsByFavID); 
    echo '<br>';*/

    $sql = 'SELECT user.id, user.username FROM user';
    $result4 = mysqli_query($conn, $sql);
    $resultCheck4 = mysqli_num_rows($result4);

    if ($resultCheck4 > 0) {
        while ($row = mysqli_fetch_assoc($result4)) {
            $userID[] = $row['id'];
            $username1[] = $row['username'];
        }
    }

    $existingUsersWithUsernamesUC = [];
    foreach ($existingUsersUC as $users) {
        $userIds = explode('<br>', $users);
        $usernames = [];
        foreach ($userIds as $userId) {
            $index = array_search($userId, $userID);
            if ($index !== false) {
                $usernames[] = $username1[$index];
            }
        }
        $existingUsersWithUsernamesUC[] = implode(', ', $usernames);
    }
}
//print_r($existingUsersWithUsernamesUC);
$finalNamesArray = array_combine($techIDsByFavID, $existingUsersWithUsernamesUC);
/*echo '<br>';
print_r($finalNamesArray); */

$sqlMasterQuery = "SELECT use_case.uc_id ucid, use_case_name, techstack_name.tech_id techid, techstack_name, verified, prod_id, product_name, com_id, com_name, favorites.fav_id favid, fav_name, created_id, favorites.created_at createdat
FROM join_favorites_user
INNER JOIN favorites
ON join_favorites_user.fav_id = favorites.fav_id
INNER JOIN favorites_item
ON favorites.fav_id = favorites_item.fav_id
INNER JOIN use_case
ON  favorites_item.uc_id = use_case.uc_id
INNER JOIN join_use_case_techstack_name_inst
ON use_case.uc_id = join_use_case_techstack_name_inst.use_case_id
INNER JOIN join_techstack_name_component_instantiation
ON join_use_case_techstack_name_inst.join_tnci_id = join_techstack_name_component_instantiation.join_tnci_id
INNER JOIN techstack_name
ON join_techstack_name_component_instantiation.tech_name_id = techstack_name.tech_id
INNER JOIN join_techstack_name_component_product
ON techstack_name.tech_id = join_techstack_name_component_product.tech_name_id
INNER JOIN join_techstack_component_product
ON join_techstack_name_component_product.tech_comp_prod_id = join_techstack_component_product.join_tech_comp_prod_id
INNER JOIN product
ON join_techstack_component_product.product_id = product.prod_id
INNER JOIN join_product_company
ON product.prod_id = join_product_company.product_id
INNER JOIN company
ON join_product_company.company_id = company.com_id
WHERE join_favorites_user.user_id = $userid
AND favorites_item.uc_id IS NOT NULL";
$sqlMasterQuery = mysqli_query($conn, $sqlMasterQuery);

$nestedArray = [];
$uniqueCheck = [];
$usecaseName = [];
$favID = [];
$favName = [];
$createdIDs = [];
$createdAts = [];

// CREATE AN IF STATEMENT THAT TESTS IF THE USER IS SHARED TO THE LIST
// Where does this come from?

if (!empty($sqlMasterQuery)) {
    while ($row = mysqli_fetch_assoc($sqlMasterQuery)) {
        $usecaseID = $row['ucid'];
        $usecaseName[$usecaseID] = $row['use_case_name'];
        $techstackID = $row['techid'];
        $techstackName[$techstackID] = $row['techstack_name'];
        $verified[$techstackID] = $row['verified'];
        $productID = $row['prod_id'];
        $productName[$productID] = $row['product_name'];
        $vendorID = $row['com_id'];
        $vendorName[$vendorID] = $row['com_name'];
        $favID = $row['favid'];
        $favName[$favID] = $row['fav_name'];
        $createdID = $row['created_id'];
        $createdIDs[$favID][] = $createdID;
        $createdAt = $row['createdat'];
        $createdAts[$favID][$createdID] = $createdAt;

        $uniqueKey = "$favID-$usecaseID-$techstackID-$productID-$vendorID";
        if (!isset($uniqueCheck[$uniqueKey])) {
            $uniqueCheck[$uniqueKey] = true;
            if (!isset($nestedArray[$favID])) {
                $nestedArray[$favID] = [];
            }
            if (!isset($nestedArray[$favID][$usecaseID])) {
                $nestedArray[$favID][$usecaseID] = [];
            }
            if (!isset($nestedArray[$favID][$usecaseID][$techstackID])) {
                $nestedArray[$favID][$usecaseID][$techstackID] = [];
            }
            if (!isset($nestedArray[$favID][$usecaseID][$techstackID][$productID])) {
                $nestedArray[$favID][$usecaseID][$techstackID][$productID] = [];
            }
            $nestedArray[$favID][$usecaseID][$techstackID][$productID][] = $vendorID;
        }
    }
}

//print_r($productName);
// Wrap the entire output in a container div to facilitate side-by-side layout
echo '<div style="display: flex; flex-wrap: nowrap; align-items: flex-start;" class="parent-class">';

// Main content block container
echo '<div style="max-width: 800px;" class="right-side">';
/*echo '<br>';
print_r($nestedArray); */
foreach ($nestedArray as $favID => $usecases) {
    // Individual content block with gap
    echo '<div style="background-color: lightblue; padding: 10px; margin-bottom: 20px;">';

    // Content block for $favName[$favID] and $formattedDate with white background
    echo '<div style="background-color: lightgrey; padding: 10px; margin-bottom: 10px;">';
    //echo '<a href="usecase.php?id=' . $favID . '"><h4>' . $favName[$favID] . '</h4></a>';
    echo '<h4>' . $favName[$favID] . '</h4>';
    //echo '<br>';

    if (isset($createdIDs[$favID])) {
        $uniqueCreatedIDs = array_unique($createdIDs[$favID]);
        foreach ($uniqueCreatedIDs as $createdID) {
            $sql = "SELECT username FROM user WHERE id = $createdID";
            $result = mysqli_query($conn, $sql);
            if ($result && mysqli_num_rows($result) > 0) {
                // Initialize the instructions text
                $favInstructionsText = '';

                // Handle form submission
                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
                    // Check if the form is submitted and matches the current favID
                    if (isset($_POST['favID']) && $_POST['favID'] == $favID) {
                        $favInstructions = mysqli_real_escape_string($conn, $_POST['favInstructions']);
                        $favIDToUpdate = mysqli_real_escape_string($conn, $_POST['favID']); // Get the favID from the form

                        // Update the specific row with the given favID
                        $sqlUpdate = "UPDATE favorites SET fav_instructions = '$favInstructions' WHERE owner_id = $userid AND fav_id = $favIDToUpdate";
                        if ($conn->query($sqlUpdate) === TRUE) {
                            //echo "Record updated successfully for fav_id: $favIDToUpdate";
                        } else {
                            echo "Error updating record: " . $conn->error;
                        }
                    }
                }

                // Fetch the fav_instructions for the given createdID and favID after potential update
                $instructionsQuery = "SELECT fav_instructions FROM favorites WHERE created_id = $createdID AND fav_id = $favID";
                $instructionsResult = mysqli_query($conn, $instructionsQuery);

                if ($instructionsResult && mysqli_num_rows($instructionsResult) > 0) {
                    $row = mysqli_fetch_assoc($instructionsResult);
                    // Check if the fav_instructions value is null or empty
                    if ($row['fav_instructions'] === null || $row['fav_instructions'] === '') {
                        $favInstructionsText = '<i>No instructions provided.</i>';
                    } else {
                        $favInstructionsText = htmlspecialchars($row['fav_instructions']);
                    }
                } else {
                    $favInstructionsText = '<i>No instructions found.</i>';
                }

                // Display the fetched instructions
                echo '<div style="margin-bottom: 10px;"><strong>Instructions: </strong>' . $favInstructionsText . '</div>';

                // Only display the form if the $userid equals $createdID
                if ($userid == $createdID) {
                    echo '<form method="POST" action="">'; // Action is set to empty string to submit to the same page.
                    echo '<input type="hidden" name="favID" value="' . htmlspecialchars($favID) . '">'; // Hidden input for favID

                    // Textbox for updating instructions
                    echo '<input type="text" name="favInstructions" id="favInstructions" placeholder="Create / update team instructions..." style="width: 350px;">';
                    echo '<button type="submit" name="update">Update</button>';
                    echo '</form>';
                }

                // Display user creation info
                while ($userRow = mysqli_fetch_assoc($result)) {
                    echo '<div><i>Created By:</i> ' . htmlspecialchars($userRow['username']);
                    if (isset($createdAts[$favID][$createdID])) {
                        $formattedDate = date('F j, Y', strtotime($createdAts[$favID][$createdID]));
                        echo ' <i>On:</i> ' . htmlspecialchars($formattedDate) . '</div>';

                        // Add another div for $finalNamesArray
                        if (isset($finalNamesArray[$favID])) {
                            echo '<div><i>Shared With:</i> ' . htmlspecialchars($finalNamesArray[$favID]) . '</div>';
                        }
                    } else {
                        echo '</div>';
                    }
                }
            }
        }
    }

    echo '</div>'; // End of white background div for $favName[$favID] and $formattedDate

    echo '<br>';

    foreach ($usecases as $usecaseID => $techstacks) {
        // Add data-usecase-id to the use case container
        echo '<div style="background-color: white; padding: 10px; margin-bottom: 10px;" data-usecase-id="' . $usecaseID . '">';
        echo '<input type="checkbox" name="save-usecases[]" value="' . $usecaseID . '"><a href="usecase.php?id=' . $usecaseID . '">' . $usecaseName[$usecaseID] . '</a>';
        echo '<br>';
        echo '<table border="1" class="data-table">';
        echo '<tr>';
        echo '<th class="col-techstack">Techstack</th>';
        echo '<th class="col-verified">Verified</th>';
        echo '<th class="col-product-heading">Product</th>';
        echo '<th class="col-vendor-heading">Vendor</th>';
        echo '</tr>';
        foreach ($techstacks as $techstackID => $products) {
            echo '<tr>';
            // Add data-techstack-id to the techstack cell
            echo '<td class="col-techstack" rowspan="' . count($products) . '"><input type="checkbox" name="save-techstacks[]" value="' . $techstackID . '"><a href="product.php?id=' . $techstackID . '">' . $techstackName[$techstackID] . '</a></td>';
            echo '<td class="col-verified" rowspan="' . count($products) . '">';
            echo $verified[$techstackID] == 1 ? "Yes" : "No";
            echo '</td>';
            foreach ($products as $productID => $vendors) {
                echo '<td class="col-product" data-product-id="' . $productID . '" data-techstack-id="' . $techstackID . '"><input type="checkbox" name="save-products[]" value="' . $productID . '"><a href="product.php?id=' . $productID . '">' . $productName[$productID] . '</a></td>';
                foreach ($vendors as $vendorID) {
                    echo '<td class="col-vendor" data-vendor-id="' . $vendorID . '"><input type="checkbox" name="save-vendors[]" value="' . $vendorID . '"><a href="vendor.php?id=' . $vendorID . '">' . $vendorName[$vendorID] . '</a></td>';
                    echo '</tr>';
                }
            }
        }
        echo '</table>';
        echo '<br>';
        echo '</div>'; // End of white background div for $usecaseName[$usecaseID]
    }
    echo '</div>';  // End of individual favName[$favID] block with margin-bottom for gap
}

echo '</div>';  // Close the main content block container

// Additional content block, adjacent to the right of the original block
echo '<div style="background-color: lightblue; padding: 10px; margin-right: 10px; max-width: 300px;" class="left-side">';
echo '<div style="background-color: lightgrey; padding: 10px; margin-left: 10px; max-width: 300px;">';
$sql = "SELECT grp_id
FROM join_user_grp
WHERE user_id = " . $userid . ";";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$grpID = [];
if ($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $grpID = $row['grp_id'];
    }
}
echo '<h4>Create New List</h4>';
if (isset($_POST['submit'])) {
    // before we insert, verify this name is not in use
    $dup = 0;
    $inputName = isset($_POST['inputName']) ? trim($_POST['inputName']) : '';
    if (!empty($inputName)) {
        $sql = "select * 
                    from favorites
                    where fav_name = '" . $inputName . "'
                        and owner_id = " . $_SESSION['id'];
        $res = mysqli_query($conn, $sql);
        if ($res->num_rows > 0) {
            echo "Error: List name already exists";
            $dup = 1;
        }
        if (!$dup) {
            $sql = "INSERT INTO favorites (created_at, fav_name, created_by, created_id, owner_id)
                VALUES ('$dateTime', '$inputName', '$username', $userid, $userid)";
            if (mysqli_query($conn, $sql) === TRUE) {
                echo "Record <strong>" . $inputName . "</strong> added successfully";
                $favIDFetch = "SELECT MAX(fav_id) AS max_fav_id FROM favorites WHERE created_id = $userid";
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }
        }
    } else {
        echo "Textbox cannot be empty.";
    }
} //echo '<br>';

$newListName = 'New List Name...';
?>
<form method="post" action="">
    <input type="text" name="inputName" id="inputId" style="width: 200px;" placeholder="<?php echo htmlspecialchars($newListName) ?>"><br />
    <?php
    $sql = "SELECT * FROM favorite_table_type";
    $result10 = mysqli_query($conn, $sql);
    if ($result10) {
        $listTypeID = array();
        $listTypeName = array();
        while ($row = mysqli_fetch_assoc($result10)) {
            $listTypeID[] = $row['table_type_id'];
            $listTypeName[] = $row['table_type'];
        }
    }
    echo '<br>';

    ?>
    <button type="submit" name="submit" id="addList">Create</button>
</form>

<?php
echo '</div>';
echo '<br>';
echo '<div style="background-color: lightgrey; padding: 10px; margin-left: 10px; max-width: 300px;">';
echo '<h4>Populate List</h4>';

echo '<label for="textInput"></label>';
//echo '<input type="text" name="textInput" id="textInput" style="width: 200px;" placeholder="Search Items to Add to List..."></input><br><br>';
include_once '../query_tests/includes/populatelist.inc.php';

//echo '<br><br>';
//echo '<button type="submit">Search</button>';
echo '<button type="submit">Update</button>';
echo '<button type="button" onclick="clearForm()">New Search</button>';
//echo '</form>';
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

//print_r($_POST);
echo '</form>';

echo '</div>';
echo '<br>';
echo '<div style="background-color: lightgrey; padding: 10px; margin-left: 10px; max-width: 300px;">';
echo '<form method="post" action="">';  // Add form with POST method
echo '<tr><th>';
echo '<h4>Share / Unshare List</h4>';
echo '<label for="userFavoritesListUC">Select User</label><br>';
echo '<select name="userFavoritesListUC[]" id="userFavoritesListUC">';
$userFavoritesListUC = userArrayDropdown($result6, $resultCheck6);

if (!empty($userFavoritesListUC)) {
    foreach ($userFavoritesListUC as $favorite) {
        echo "<option value='{$favorite[0]}'>{$favorite[1]}</option>";
    }
}
echo '</select><br><br>';

echo '<label for="selectList">Select List</label><br>';
echo '<select name="selectList[]" id="selectList">';
$sqlValidate = "SELECT DISTINCT fav_name, favorites_item.fav_id favid
FROM favorites_item
INNER JOIN favorites
ON favorites_item.fav_id = favorites.fav_id
WHERE favorites.owner_id = $userid";
$resultSQLValidate = mysqli_query($conn, $sqlValidate);
$resultCheckSQLValidate = mysqli_num_rows($resultSQLValidate);

function validateArrayDropdown($resultSQLValidate, $resultCheckSQLValidate)
{
    $validateList = []; // Initialize the array
    if ($resultCheckSQLValidate > 0) {
        while ($row = mysqli_fetch_assoc($resultSQLValidate)) {
            $validateList[] = [$row['fav_id'], $row['fav_name']];
        }
        return $validateList;
    } else {
        return [];
    }
}
$selectList = coworkerArrayDropdown($resultSQLCoworkers, $resultCheckSQLCoworkers);

if (!empty($selectList)) {
    foreach ($selectList as $list) {
        echo "<option value='{$list[0]}'>{$list[1]}</option>";
    }
}
echo '</select>';

echo '<br>';
echo '<div>';
echo '<br>';
echo '<button type="submit" name="addUserToList" value="addUserToList">Add</button>';  // Remove array notation
echo '<button type="submit" name="removeUserFromList" value="removeUserFromList">Remove</button>';
echo '</div>';
echo '</th></tr>';
echo '</form>';  // Close form
echo '</div>';




echo '<br>';
echo '<div style="background-color: lightgrey; padding: 10px; margin-left: 10px; max-width: 300px;">';
echo '<h4>Validate Lists</h4>'; /*
echo '<label for="validateList">Select List</label><br>';
echo '<select name="validateList[]" id="validateList">';
$validateList = validateArrayDropdown($resultSQLValidate, $resultCheckSQLValidate);


if (!empty($validateList)) {
    foreach ($validateList as $list) {
        echo "<option value='{$list[0]}'>{$list[1]}</option>";
    }
}
echo '</select><br><br>'; 
*/
echo '<form method="post" action="#">';
include_once 'eleven.php';
$formSubmitted = isset($_POST['submitValidation']);
?>
<script>
    var indexArray = <?php echo json_encode($indexArray); ?>;
    //console.log(indexArray)
    var formSubmitted = <?php echo $formSubmitted ? 'true' : 'false'; ?>;
</script>
<?php

// WHAT DO I WANT THIS QUERY TO DO?
// 1. Take each key element from the list (unique id for use cases, techstacks, products, or vendors, depending on the type of list it is) and put it in an array
// 2. Eliminate any duplicates from the array
// 3. Run the search query and return the corresponding elements relative to those on the list (if it's a techstack list, return unique IDs for techstacks, for example)
// 4. Compare the two arrays, and create a new array that contains only the values that match in each of the orginal two arrays
// 5. If an element in a new array matches an element in the list that was just queries, make that element bold
// 6. If an element in the list is not matched by an element in the new array, create a strike-through

// Design Feature: Two buttons in each techstack cell: Upvote or Clear. The final column in the table will list all the upvotes, which will refresh in real time. 
//if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submitValidation'])) {
if (!empty($indexArray)) {
    if (1 > 0) {

        include_once '../query_tests/includes/search.inc.php';
?>
        <script>
            function toggleOptions(id) {
                var options = document.getElementById(id);
                if (options.style.display === "none") {
                    options.style.display = "block";
                } else {
                    options.style.display = "none";
                }
            }
        </script>
    <?php
        echo '<br>';
        echo '<button type="submit" name="submitValidation" value="1">Submit Query</button>';
        echo '<button type="button" onclick="clearHashAndReload();" name="clearValidation">Clear All</button><br>';


        $implodedIndexArray = implode(',', $indexArray);

        $sqlValidateProd = "SELECT DISTINCT product.prod_id prodid
        FROM use_case
        INNER JOIN join_use_case_techstack_name_inst
        ON use_case.uc_id = join_use_case_techstack_name_inst.use_case_id
        INNER JOIN join_techstack_name_component_instantiation
        ON join_use_case_techstack_name_inst.join_tnci_id = join_techstack_name_component_instantiation.join_tnci_id
        INNER JOIN techstack_name
        ON join_techstack_name_component_instantiation.tech_name_id = techstack_name.tech_id
        INNER JOIN join_techstack_name_component_product
        ON techstack_name.tech_id = join_techstack_name_component_product.tech_name_id
        INNER JOIN join_techstack_component_product
        ON join_techstack_name_component_product.tech_comp_prod_id = join_techstack_component_product.join_tech_comp_prod_id
        INNER JOIN product
        ON join_techstack_component_product.product_id = product.prod_id
        WHERE use_case.uc_id IN ($implodedIndexArray)
        ORDER BY product.prod_id";

        $resultSQLValidateProd = mysqli_query($conn, $sqlValidateProd);
        if (!empty($resultSQLValidateProd)) {
            while ($row = mysqli_fetch_assoc($resultSQLValidateProd)) {
                $prodArray[] = $row['prodid'];
            }
        }
    }
} else {
    include_once '../query_tests/includes/search.inc.php';
    ?>
    <script>
        function toggleOptions(id) {
            var options = document.getElementById(id);
            if (options.style.display === "none") {
                options.style.display = "block";
            } else {
                options.style.display = "none";
            }
        }
    </script>
<?php
    echo '<br>';
    echo '<button type="submit" name="submitValidation" value="1">Submit Query</button>';
    echo '<button type="button" onclick="clearHashAndReload();" name="clearValidation">Clear All</button><br>';
}

//print_r($prodArray);
?>
<br>


</form>
</body>

</html>


<?php
echo '</div>';

echo '</div>';
echo '</div>';
echo '<script>
document.addEventListener("DOMContentLoaded", function() {
    const columns = ["techstack", "verified", "product", "vendor"];
    const maxWidths = {};

    columns.forEach(column => {
        maxWidths[column] = 0;
        document.querySelectorAll(".col-" + column).forEach(cell => {
            const width = cell.offsetWidth;
            if (width > maxWidths[column]) {
                maxWidths[column] = width;
            }
        });
    });

    columns.forEach(column => {
        document.querySelectorAll(".col-" + column).forEach(cell => {
            cell.style.width = maxWidths[column] + "px";
        });
    });
});
</script>';

echo '
<script>
document.addEventListener("DOMContentLoaded", function() {
    const parent = document.querySelector(".parent-class");
    const rightSideDiv = document.querySelector(".right-side");
    const leftSideDiv = document.querySelector(".left-side");
    parent.innerHTML = "";
    parent.appendChild(leftSideDiv);
    parent.appendChild(rightSideDiv);
});
</script>
';

?>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (formSubmitted) {
            // Process Product cells and apply corresponding Vendor and Techstack styles
            var productCells = document.querySelectorAll(".col-product");
            productCells.forEach(function(productCell) {
                var productId = productCell.getAttribute("data-product-id");
                var techStackCell = productCell.closest('tr').querySelector('[data-techstack-id]');
                var vendors = productCell.closest('tr').querySelectorAll('.col-vendor');
                //console.log(indexArray)
                if (indexArray.includes(productId)) {
                    productCell.classList.add("font-bold");
                    // Apply the same class to corresponding vendor cells
                    vendors.forEach(function(vendorCell) {
                        vendorCell.classList.add("font-bold");
                    });
                } else {
                    productCell.classList.add("font-not-bold");
                    // Apply the same class to corresponding vendor cells
                    vendors.forEach(function(vendorCell) {
                        vendorCell.classList.add("font-not-bold");
                    });

                    // Apply "font-not-bold" to the techstack cell if any product is "font-not-bold"
                    if (techStackCell) {
                        techStackCell.classList.add("font-not-bold");
                    }
                }
            });

            // Handle Techstack cells
            var techstackCells = document.querySelectorAll("[data-techstack-id]");
            techstackCells.forEach(function(techstackCell) {
                var techstackId = techstackCell.getAttribute("data-techstack-id");
                var associatedProducts = document.querySelectorAll("[data-product-id]");
                console.log(associatedProducts)
                var allProductsBold = true;
                associatedProducts.forEach(function(productCell) {
                    if (productCell.closest('tr').querySelector('[data-techstack-id="' + techstackId + '"]')) {
                        if (productCell.classList.contains("font-not-bold")) {
                            allProductsBold = false;
                        }
                    }
                });

                if (!allProductsBold) {
                    techstackCell.classList.add("font-not-bold");
                } else {
                    techstackCell.classList.add("font-bold");
                }
            });
            /*    var techstackCells = document.querySelectorAll("[data-techstack-id]");

                techstackCells.forEach(function(techstackCell) {
                    var techstackId = techstackCell.getAttribute("data-techstack-id");
                    var associatedProducts = document.querySelectorAll('[data-product-techstack-id="' + techstackId + '"][data-product-id]');

                    var allProductsBold = true;
                    associatedProducts.forEach(function(productCell) {
                        if (productCell.classList.contains("font-not-bold")) {
                            allProductsBold = false;
                        }
                    });

                    if (!allProductsBold) {
                        techstackCell.classList.add("font-not-bold");
                    } else {
                        techstackCell.classList.add("font-bold");
                    }
                }); */
            // Handle Usecase cells
            var usecaseCells = document.querySelectorAll("[data-usecase-id]");
            usecaseCells.forEach(function(usecaseCell) {
                var usecaseId = usecaseCell.getAttribute("data-usecase-id");
                var associatedTechStacks = document.querySelectorAll('[data-techstack-id]');

                var allTechStacksNotBold = true;
                var anyTechStackBold = false;

                associatedTechStacks.forEach(function(techstackCell) {
                    if (techstackCell.closest('[data-usecase-id="' + usecaseId + '"]')) {
                        if (!techstackCell.classList.contains("font-not-bold")) {
                            allTechStacksNotBold = false;
                        }
                        if (techstackCell.classList.contains("font-bold")) {
                            anyTechStackBold = true;
                        }
                    }
                });

                if (allTechStacksNotBold) {
                    usecaseCell.querySelector('a').classList.add("font-not-bold");
                }

                // Apply "font-bold" to usecase if any techstack is "font-bold"
                if (anyTechStackBold) {
                    usecaseCell.querySelector('a').classList.add("font-bold");
                }
            });
        }
    });
</script>


<script>
    function clearHashAndReload() {
        // Check if the URL contains a hash
        if (window.location.hash) {
            // Remove the hash part from the URL
            window.location.hash = ''; // This clears the hash directly
        }
        // Reload the page
        window.location.href = window.location.href.split('#')[0]; // Reload without the hash
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rightSideDiv = document.querySelector('.right-side');

        function setDivHeight() {
            // Set the height to 100px less than the viewport height
            rightSideDiv.style.height = `${window.innerHeight - 100}px`;
        }

        // Set the initial height
        setDivHeight();

        // Adjust height on window resize
        window.addEventListener('resize', setDivHeight);

        // Example: Adding new content dynamically
        function addContent() {
            const newContent = document.createElement('p');
            rightSideDiv.appendChild(newContent);
        }

        // Call this function to add new content (example usage)
        addContent();
    });
</script>