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

//This successfully sends checkbox-selected data from 'Vendor' to the query_log_product table
if (isset($_POST['companyArray']) and is_array($_POST['companyArray'])) {
    foreach ($_POST['companyArray'] as $companyArray) {
        $testQueryPost = "INSERT INTO query_log_product (ts, user, query_no, attribute, class) VALUES ('$dateTime', '$username', '$queryNumberIncrement', '$companyArray', 'Vendor');";
        mysqli_query($conn, $testQueryPost);
    }
}

//$infraTypeNumber determines if any checkboxes under 'Vendor' have been selected, and if so, activates the following loop.
$vendorNumber = isset($_POST['companyArray']);

//This loop intakes data from checked checkboxes under 'Vendor', and outputs associated use case id's from the use_case table.
$arr9 = array();

if ($vendorNumber > 0) {
    $sql = "SELECT DISTINCT prod_id
    FROM query_log_product
    INNER JOIN company
    ON query_log_product.attribute = company.com_name
    INNER JOIN join_product_company
    ON join_product_company.company_id = company.com_id
    INNER JOIN product
    ON join_product_company.product_id = product.prod_id
    WHERE query_no = $queryNumberIncrement
    AND class = 'Vendor'
    ORDER BY prod_id";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    if ($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $arr9[] = $row;
        }
    }
} else {
    $sql = "SELECT prod_id FROM product";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);
    if ($resultCheck > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $arr9[] = $row;
        }
    }
}



/*
$favIDFetch = "SELECT MAX(fav_id) AS max_fav_id FROM favorites WHERE created_id = $userid";
$result = mysqli_query($conn, $favIDFetch);
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $maxFavID = $row['max_fav_id'];
    $maxFavID = intval($maxFavID);
    echo $userid;
    echo '<br>';
    echo is_integer($userid);
    echo '<br>';
    echo $maxFavID;
    echo '<br>';
    echo var_dump($maxFavID);
}
$sqlList = "INSERT INTO join_favorites_item_user (fav_id, user_id) VALUES ($maxFavID, $userid)";
$result = mysqli_query($conn, $sqlList); */

/*

<?php
include_once '../query_tests/includes/session.inc.php';
$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";

$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if(!$conn) {
    die("Connection failed" . mysqli_connect_error());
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

var_dump($favListID);

// Output the lists in HTML tables
foreach ($lists as $fav_name => $products) {
    echo "<strong>$fav_name:</strong><br>";
    echo "<i>Created by: </i>$username<br>";
    echo "<i>Shared with: </i>$username";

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

    echo "<table style='border-collapse: collapse; border: 1px solid black;'>";
    echo "<tr><th style='border: 1px solid black;'>Product Name</th><th style='border: 1px solid black;'>Vendor Name</th></tr>";
    foreach ($products as $product) {
        $product_name = $product['product_name'];
        $prod_id = $product['prod_id'];
        $com_name = $product['com_name'];
        $com_id = $product['com_id'];
        echo "<tr><td style='border: 1px solid black;'><a href='product.php?product=$prod_id'>$product_name</a></td><td style='border: 1px solid black;'><a href='company.php?company=$com_id'>$com_name</a></td></tr>";
    }
    echo "</table>";
    // HTML form with pick list for adding users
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
}

if(isset($_POST['addUser'])) {
    $sql = "INSERT INTO join_favorites_user (fav_id, user_id) VALUES ($favListID, $newUserID)";
    mysqli_query($conn, $sql);
}

if(isset($_POST['removeUser'])) {
    $sql = "DELETE FROM join_favorites_user WHERE fav_id = $favListID AND user_id = $newUserID";
    mysqli_query($conn, $sql);
}
var_dump($fav_name);
/*
You need to remove users from the dropdown when they are added to the list
You also need to print users who have been added to the list above the list

if 
    1. removeUser isset
    2. $userID = $newUserID // If the current session is equal to the 
    3. $userID = $fav_created_by // If the current session is equal to the list creator 


if(isset($_POST['submit']) && $_POST['submit'] === 'Add') {
    $selectedUser = $_POST['addRemoveUser'];
    $sql = "INSERT INTO join_favorites_grp (favorite_id, grp_id) VALUES ('var1', $grp_id)";
}
*/

    // In order for the above function to work, we need one more table called list_access
        // This table will be connected to user and nothing else
        // Each time a new list is created in user


    // DONE ... Maybe what we want to do is a CONCAT or a GROUP BY product?...
    // DONE ... Then we can iterate out by list name, creating a new table for each list, and have the contents of each list pop up automatically...
    // ... Also create 4 permanent markers on the page: Use Case Lists, Techstack Lists, Vendor Lists, and Product Lists. 
        // ... Categories with no lists will have a default "No Lists" filler.
        // ... Each list header will be accompanied by an "Add new list" button.
// Add in list name (aka favorites.fav_id) as a "WHERE" condition, and reference each list from the script as a variable so information can be sorted by list
// Create version for all four list types (product, company, techstack, and use case)
// Create mechanism to add new people to the list (the user is associated with the grp, and the grp is associated with the favorites).
    // So if a user is adding another user to a list, User A would need a mechanism to 
        // a) access people who belong to the same company
        // b) add one or more of those people to the join_favorites_grp table. 
            // this can be done with a multiselect dropdown, for now, so multiple team members can be added at once...

/*
$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$prodResult = [];
if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $prodResult[] = $row['product_name'];
        $techFav[] = $row['product_id'];
        $favList[] = $row['fav_id'];
        $prodID[] = $row['prod_id'];
        $prodName[] = $row['product_name'];
        $favName[] = $row['fav_name'];
    }
}

var_dump($prodResult);
echo '<br><br>';
var_dump($favList);
echo '<br><br>';
*/

/*
foreach($favName as $fav) {
    echo '<strong>'.$fav.'</strong><br>';
    foreach($prodName as $prod) {
        echo $prod.'<br>';
    }
}
*/


//echo $username;
//echo $userid;

/*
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
*/

//$user = implode(",", $user);


/*
$sql = "SELECT user.id, user.userUid, join_user_grp.user_id, product.product_name, favorites_item.product_id
FROM product
RIGHT JOIN favorites_item 
ON product.prod_id = favorites_item.product_id
RIGHT JOIN user 
ON user.id = favorites_item.created_by
RIGHT JOIN join_user_grp
ON join_user_grp.user_id = user.id
WHERE user.id 
IN (" . $user . ")
AND join_user_grp.grp_id
IN (" . $grp . ")
AND product_id IS NOT NULL";
*/

/*
$sql = "SELECT techstack_name, favorites_item.tech_id
FROM favorites_item
INNER JOIN techstack_name
ON techstack_name.tech_id = favorites_item.tech_id
";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $techResult[] = $row['techstack_name'];
        $techFav[] = $row['tech_id'];
    }
}

var_dump($techResult);

echo '<br><br>';
*/

/*
    $sql = "SELECT id, username, userUid, active, user_id, grp_id
    FROM join_user_grop
    RIGHT JOIN user
    ON user.id = join_user_grp.user_id
    WHERE active
    IN 1
    AND id
    IN user_id";
    */
