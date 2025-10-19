<?php
include_once 'includes/dbh.inc.php';
include_once 'includes/header.inc.php';
include_once 'includes/listtechstack.inc.php';
include_once 'includes/listusecase.inc.php';
include_once 'includes/listproduct.inc.php';
include_once 'includes/listvendor.inc.php';
include_once 'includes/additionalfavoritesinfo.inc.php';
$favIDFetch = 0;
$tableType = 2;

if (isset($_POST['submit'])) {
    // before we insert, verify this name is not in use
    $dup = 0;
    $inputName = isset($_POST['inputName']) ? trim($_POST['inputName']) : '';
    if (!empty($inputName)) {
        $sql = "select * 
                    from favorites
                    where fav_name = '".$inputName."'
                        and owner_id = ". $_SESSION['id'];
        $res = mysqli_query($conn, $sql);
        if ($res->num_rows > 0) {
            echo "Error: List name already exists";
            $dup = 1;
        }
        if (!$dup) {
            $sql = "INSERT INTO favorites (created_at, fav_name, created_by, owner_id, created_id, table_type)
                VALUES ('$dateTime', '$inputName', '$username', $userid, $userid, $tableType)";
            if (mysqli_query($conn, $sql) === TRUE) {
                echo "Record <strong>". $inputName . "</strong> added successfully";
                $favIDFetch = "SELECT MAX(fav_id) AS max_fav_id FROM favorites WHERE created_id = $userid";
                $result = mysqli_query($conn, $favIDFetch);
                if($result) {
                    $row = mysqli_fetch_assoc($result);
                    $maxFavID = $row['max_fav_id'];
                    $maxFavID = intval($maxFavID);
                }
                $sqlList = "INSERT INTO join_favorites_user (fav_id, user_id) VALUES ($maxFavID, $userid)";
                $result = mysqli_query($conn, $sqlList);
            } else {
                echo "Error: " . $sql . "<br>" . mysqli_error($conn);
            }
        }
    } else {
        echo "Textbox cannot be empty.";
    }
}

//NEED TO FIRST CREATE A QUERY THAT TIES THE USERID TO THE APPROPRIATE COMPANY OR COMPANIES. 
$sql = "SELECT user_id, grp_id
FROM join_user_grp
WHERE user_id =" . $userid;
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$user = [];
$grp = [];
if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $user = $row['user_id'];
        $grp = $row['grp_id'];
    }
}

//print is_string($user);
echo 'User ID: ';
print_r('<strong>'.$user.'</strong>');
echo '<br>';
echo 'Company ID affiliated with User: ';
print_r('<strong>'.$grp.'</strong>');

//////////////////////////////////////////////////////

$sql = "SELECT company.com_id, company.com_name, user.id, user.userUid, user.username, join_user_grp.user_id, join_user_grp.grp_id, product.product_name, product.prod_id, favorites.fav_name, favorites_item.product_id favPID, favorites.created_by, favorites.fav_id favListID, grp.grp_id g
FROM company
RIGHT JOIN join_product_company
ON company.com_id = join_product_company.company_id
RIGHT JOIN product
ON join_product_company.product_id = product.prod_id
RIGHT JOIN favorites_item 
ON product.prod_id = favorites_item.product_id
RIGHT JOIN favorites
ON favorites_item.fav_id = favorites.fav_id
RIGHT JOIN join_favorites_grp
ON join_favorites_grp.favorite_id = favorites.fav_id
RIGHT JOIN grp
ON grp.grp_id = join_favorites_grp.grp_id
RIGHT JOIN join_user_grp
ON join_user_grp.grp_id = grp.grp_id
RIGHT JOIN user
ON user.id = join_user_grp.user_id
WHERE join_user_grp.user_id 
IN (" . $user . ")
AND join_user_grp.grp_id
IN (" . $grp . ")
AND favorites_item.product_id IS NOT NULL";


echo '<br><br>';


$result = mysqli_query($conn, $sql);

// Initialize an array to store lists
$lists = [];

// Fetch rows and organize them into the lists array
while ($row = mysqli_fetch_assoc($result)) {
    $fav_name = $row['fav_name'];
    $product_name = $row['product_name'];
    $prod_id = $row['prod_id']; 
    $com_name = $row['com_name'];
    $com_id = $row['com_id']; 
    $fav_created_by = $row['created_by'];
    $username = $row['username'];
    $user_id = $row['id'];
    $grp_id = $row['g'];
    $favListID = intval($row['favListID']);
    

    // If the fav_name doesn't exist in the lists array, create a new array for it
    if (!array_key_exists($fav_name, $lists)) {
        $lists[$fav_name] = [];
    }


    // Add the product_name, prod_id, com_name, and com_id to the array corresponding to the fav_name
    $lists[$fav_name][] = [
        'product_name' => $product_name,
        'prod_id' => $prod_id,
        'com_name' => $com_name,
        'com_id' => $com_id 
//        'favListID' => $favListID
    ];
}

//var_dump($favListID);

// Output the lists in HTML tables
foreach ($lists as $fav_name => $products) {
    echo "<strong>$fav_name:</strong><br>";
    echo "<i>Created by: </i>$username<br>";
    echo "<i>Shared with: </i>$username<br>";

    // if the listID of the list in question matches a listID in join_favorites_user && the user_id of those list IDs also matches, print after "Shared with: "
    // How can I identify the lsit in question? 
    // foreach (ListA, ListB, etc) as (item)
    // if (paired with username)
    // echo the username out

    // How can I identify ListA, ListB, etc?

    $sql = "SELECT * FROM join_favorites_user WHERE fav_id = $favListID";
    $result = mysqli_query($conn, $sql);
    if($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $listID[] = $row['fav_id'];
            $listUser[] = $row['user_id'];
        }
    } else {
        echo "no";
    }

    $favListID = intval($favListID);

    //var_dump($favListID);
    //is_array($favListID);
}
// Gets userID and groupID

$sql = "SELECT user_id, grp_id
FROM join_user_grp
WHERE user_id =" . $userid;
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$user = [];
$grp = [];
if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $user = $row['user_id'];
        $grp = $row['grp_id'];
    }
}

// sql dropdown 

$sql = "SELECT * FROM join_favorites_user WHERE fav_id = $favListID";
    $result = mysqli_query($conn, $sql);
    if($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $listID[] = $row['fav_id'];
            $listUser[] = $row['user_id'];
        }
    } else {
        echo "no";
    }
    //print_r($favListID);
    $favListID = intval($favListID);
    //echo $favListID;
    //var_dump($favListID);

$sqlDropdown = "SELECT username, active, grp_id, user_id 
FROM join_user_grp
RIGHT JOIN user
ON user.id = join_user_grp.user_id
WHERE grp_id 
IN (" . $grp . ")
AND active = 1
ORDER BY username";
$resultSQL = mysqli_query($conn, $sqlDropdown);

require_once 'includes/favorites.inc.php';

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/*
$sql = "SELECT DISTINCT techstack_name, favorite_item.tech_id f, tech_id, product_id, uc_id, vendor_id 
FROM favorite_items
INNER JOIN techstack_name
ON techstack_name.tech_id = favorite_items.tech_id
WHERE f IS NOT NULL";
*/

echo '<p><strong>Use Case Lists</strong></p>';
echo '<table style="border-collapse: collapse; border: 1px solid black;">'; // Start the HTML table with border styling
echo '<tr>'; // Start a table row for the headers
echo '<th style="border: 1px solid black;">List Name</th>'; // Header for column1 with border styling
echo '<th style="border: 1px solid black;">Created By</th>';
echo '<th style="border: 1px solid black;">Created On</th>';
echo '<th style="border: 1px solid black;">Use Case Names</th>'; // Header for column2 with border styling
echo '<th style="border: 1px solid black;">Existing Users</th>'; // Header for column2 with border styling
echo '<th style="border: 1px solid black;" colspan="2">Add / Remove Users</th>'; // Header for the last column spanning multiple rows
echo '</tr>'; // End the table row for headers

foreach ($usecaseIDsByFavID as $fav => $ucs) {
    if (!empty(array_filter($ucs, function($uc) { return $uc !== null; }))) {
        echo '<tr>'; // Start a new table row for each $fav
        echo '<td style="border: 1px solid black;">' . $fav . '</td>'; // Output the value of column1 with border styling
        echo '<td style="border: 1px solid black;">' . $listCreator . '</td>';
        echo '<td style="border: 1px solid black;">' . date("F j, Y", strtotime($create)) . '</td>';
        echo '<td style="border: 1px solid black;">'; // Start a new table cell for column2 with border styling
        foreach ($ucs as $index => $uc) {
            $ucNameToShow = isset($ucName[$index]) ? $ucName[$index] : ''; 
            if ($uc !== null) {
                echo '<a href="' . $uc . '">' . $ucNameToShow . '</a><br>'; // Output the values of column2
            }
        }
        echo '</td>'; // End the table cell for column2
        echo "<td style='border: 1px solid black;'>";
        // Fetch usernames for the given $favoriteID
        $sqlDropdown = "SELECT user.username 
                        FROM join_favorites_user 
                        INNER JOIN user ON join_favorites_user.user_id = user.id
                        WHERE join_favorites_user.fav_id = $favoriteID";
        $resultDropdown = mysqli_query($conn, $sqlDropdown);
        $existingUsers = array(); // Array to store existing users without duplicates
        // Collect usernames without duplicates
        while ($rowDropdown = mysqli_fetch_assoc($resultDropdown)) {
            $existingUsers[] = $rowDropdown['username'];
        }
        // Remove duplicate usernames
        $existingUsers = array_unique($existingUsers);
        // Display existing users without duplicates
        foreach ($existingUsers as $username) {
            echo $username . '<br>';
        }
        echo "</td>";
        echo "<td style='border: 1px solid black;'>";
        echo "<form action='#' method='post'>";
        echo "<select id='addRemoveUser' name='addRemoveUser[]' multiple>";
        if (mysqli_num_rows($resultSQL) > 0) {
            while ($row = mysqli_fetch_assoc($resultSQL)) {
                echo '<option value="' . $row['user_id'] . '">' . $row['username'] . '</option>';
            }
        }
        echo "</select>";
        echo "<input type='submit' name='addUser' value='Add'>";
        echo "<input type='submit' name='removeUser' value='Remove'>";
        echo "</form>";
        echo "</td>";
        echo '</tr>'; // End the table row
    }
}

echo '</table>'; // End the HTML table

if(isset($_POST['addUser'])) {
    if(isset($_POST['addRemoveUser'])) {
        foreach($_POST['addRemoveUser'] as $selectedUserID) {
            $sql = "INSERT INTO join_favorites_user (fav_id, user_id) VALUES ($favoriteID, $selectedUserID)";
            mysqli_query($conn, $sql);
        }
    }
}

if(isset($_POST['removeUser'])) {
    if(isset($_POST['addRemoveUser'])) {
        foreach($_POST['addRemoveUser'] as $selectedUserID) {
            $sql = "DELETE FROM join_favorites_user WHERE fav_id = $favoriteID AND user_id = $selectedUserID";
            mysqli_query($conn, $sql);
        }
    }
}

echo '<br><br>';

//////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

echo '<p><strong>Techstack Lists</strong></p>';
echo '<table>'; // Start the HTML table
echo '<tr>'; // Start a table row for the headers
echo '<th>List Name</th>'; // Header for column1
echo '<th>Techstack Names</th>'; // Header for column2
echo '</tr>'; // End the table row for headers

foreach ($techIDsByFavID as $fav => $techs) {
    if (!empty(array_filter($techs, function($tech) { return $tech !== null; }))) {
        echo '<tr>'; // Start a new table row for each $fav
        echo '<td>' . $fav . '</td>'; // Output the value of column1
        echo '<td>'; // Start a new table cell for column2
        foreach ($techs as $index => $tech) {
            $techNameToShow = isset($techName[$index]) ? $techName[$index] : ''; 
            if ($tech !== null) {
                echo '<a href="' . $tech . '">' . $techNameToShow . '</a><br>'; // Output the values of column2
            }
        }
        echo '</td>'; // End the table cell for column2
        echo '</tr>'; // End the table row
    }
}

echo '</table>'; // End the HTML table

echo '<br><br>';

echo '<p><strong>Vendor Lists</strong></p>';
echo '<table>'; // Start the HTML table
echo '<tr>'; // Start a table row for the headers
echo '<th>List Name</th>'; // Header for column1
echo '<th>Vendor Names</th>'; // Header for column2
echo '</tr>'; // End the table row for headers

foreach ($vendorIDsByFavID as $fav => $vendors) {
    if (!empty(array_filter($vendors, function($vendor) { return $vendor !== null; }))) {
        echo '<tr>'; // Start a new table row for each $fav
        echo '<td>' . $fav . '</td>'; // Output the value of column1
        echo '<td>'; // Start a new table cell for column2
        foreach ($vendors as $index => $vendor) {
            $vendorNameToShow = isset($vendorName[$index]) ? $vendorName[$index] : ''; 
            if ($vendor !== null) {
                echo '<a href="' . $vendor . '">' . $vendorNameToShow . '</a><br>'; // Output the values of column2
            }
        }
        echo '</td>'; // End the table cell for column2
        echo '</tr>'; // End the table row
    }
}

echo '</table>'; // End the HTML table

echo '<br><br>';

echo '<p><strong>Product Lists</strong></p>';
echo '<table>'; // Start the HTML table
echo '<tr>'; // Start a table row for the headers
echo '<th>List Name</th>'; // Header for column1
echo '<th>Product Names</th>'; // Header for column2
echo '</tr>'; // End the table row for headers

foreach ($productIDsByFavID as $fav => $products) {
    if (!empty(array_filter($products, function($prod) { return $prod !== null; }))) {
        echo '<tr>'; // Start a new table row for each $fav
        echo '<td>' . $fav . '</td>'; // Output the value of column1
        echo '<td>'; // Start a new table cell for column2
        foreach ($products as $index => $prod) {
            $productNameToShow = isset($productName[$index]) ? $productName[$index] : ''; 
            if ($prod !== null) {
                echo '<a href="' . $prod . '">' . $productNameToShow . '</a><br>'; // Output the values of column2
            }
        }
        echo '</td>'; // End the table cell for column2
        echo '</tr>'; // End the table row
    }
}

echo '</table>'; // End the HTML table


echo '<br><br>';

/*
    $favoritesList = techstackArrayDropdown($result1, $resultCheck1);
    for ($i=0; $i< count($favoritesList); $i++){
        echo "<tr>";
        echo "<td><strong>".$favoritesList[$i][0]."</strong></td>";     
        echo "<td><a href='favorite_detail.php?fav_id=". $favoritesList[$i][1] ."'>".$favoritesList[$i][1]."</a></td>"; 
        echo "</tr>";
    }
    */
    ?>
    </tbody>
</table>
</div>
<br><br>
<?php
$newListName = 'Create New List...';

?>
<form method="post" action="#">
<input type="text" name="inputName" id="inputId" placeholder="<?php echo htmlspecialchars($newListName) ?>"><br/>
<?php
$sql = "SELECT * FROM favorite_table_type";
$result = mysqli_query($conn, $sql);
if($result) {
    $listTypeID = array();
    $listTypeName = array();
    while($row = mysqli_fetch_assoc($result)) {
        $listTypeID[] = $row['table_type_id'];
        $listTypeName[] = $row['table_type']; 
    }
}
/*
echo "<select id='selectListType' name='selectListType'>";
echo "<option value='' disabled selected>Select List Type...</option>";
if (!empty($listTypeID)) {
    for ($i = 0; $i < count($listTypeID); $i++) {
        echo '<option value="' . $listTypeID[$i] . '">' . $listTypeName[$i] . '</option>';
    }
}
echo "</select>";
*/

//var_dump($listTypeID);
//list($ucID, $techID, $vendorID, $productID) = listType($result1, $resultCheck1);
//var_dump($techID);
//foreach($techID as $row) {
//    echo $row . '<br>';
//}
//echo '<br>';
$conn->close();
?>
<button type="submit" name="submit">Create</button>
</form>


<?php

    // 1. Delete all lists in Favorites that are not yet in Favorites_item
    // 2. Add Whatever Lists remain to Join_Favorites_User
    // 3. Write remaining code to:
        // a) Associate list access with Join_Favorites_User (rather than from Favorites or Favorites_Item, as it currently is written)
        // b) Write new code allowing people with list access to add other users within a group to join_favorites_user
        // c) Create policy via if() statement that makes it impossible for someone to delete a list creator from having access to it.
/*
        echo "<form action='#' method='post'>";
echo "<label for='addRemoveUser'>Add / Remove Users: </label>";
echo "<select id='addRemoveUser' name='addRemoveUser'>";
echo "<option value='' disabled selected>Select One...</option>";

$sql = "SELECT username, active, grp_id, user_id 
FROM join_user_grp
RIGHT JOIN user
ON user.id = join_user_grp.user_id
WHERE grp_id 
IN (" . $grp . ")
AND active = 1";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $newUserID = $row['user_id'];
        echo '<option value="' . $row['user_id'] . '">' . $row['username'] . '</option>';
    }
}
echo "</select>";
echo "<input type='submit' name='addUser' value='Add'>";
echo "<input type='submit' name='removeUser' value='Remove'>";
echo "</form>";
echo "<br>";

*/
