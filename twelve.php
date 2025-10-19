<?php
include_once '../query_tests/includes/favorites.inc.php';
include_once '../query_tests/includes/session.inc.php';
$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";

$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if(!$conn) {
    die("Connection failed" . mysqli_connect_error());
}

$sqlProject = "SELECT fav_id, fav_name, DATE_FORMAT(created_at, '%b %d, %Y') AS formatted_datetime 
FROM favorites 
WHERE fav_id = 280";
$resultProject = mysqli_query($conn, $sqlProject);

$sqlUseCase = "SELECT fav_item_id, fav_id, favorites_item.uc_id, use_case_name
FROM favorites_item 
INNER JOIN use_case
ON favorites_item.uc_id = use_case.uc_id
WHERE fav_id = 280
ORDER BY use_case_name";
$resultUseCase = mysqli_query($conn, $sqlUseCase);

$sqlCreatedBy = "SELECT created_id, username
FROM favorites
INNER JOIN user
ON favorites.created_id = user.id
WHERE fav_id = 280";
$resultCreatedBy = mysqli_query($conn, $sqlCreatedBy);

$sqlTechstackName = "SELECT * 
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
INNER JOIN join_product_company
ON product.prod_id = join_product_company.product_id
INNER JOIN company
ON join_product_company.company_id = company.com_id";
$sqlTechstackName = mysqli_query($conn, $sqlTechstackName);

if (!empty($sqlTechstackName)) {
    while ($row = mysqli_fetch_assoc($sqlTechstackName)) {
        $usecaseID[] = $row['uc_id'];
        $techstackID[] = $row['tech_id'];
        $techstackName[] = $row['techstack_name'];
        $vendorID[] = $row['com_id'];
        $vendorName[] = $row['com_name'];
        $productID[] = $row['prod_id'];
        $productName[] = $row['product_name'];
    }
}

$newArray = [];
foreach ($usecaseID as $index => $value) {
    $newArray[] = [$value => $techstackID[$index]];
}


print_r($newArray);
echo '<br><br>';
$uniqueArrays = [];

foreach ($newArray as $subarray) {
    if (!in_array($subarray, $uniqueArrays)) {
        $uniqueArrays[] = $subarray;
    }
}

print_r($uniqueArrays);



echo '<br><br>';



if (!empty($resultProject)) {
    while ($row = mysqli_fetch_assoc($resultProject)) {
        $favID[] = $row['fav_id'];
        $favName[] = $row['fav_name'];
        $createdAt = $row['formatted_datetime'];
    }
}

if (!empty($resultUseCase)) {
    while ($row = mysqli_fetch_assoc($resultUseCase)) {
        $favItemID[] = $row['fav_item_id'];
        //$favID[] = $row['fav_id'];
        $ucID[] = $row['uc_id'];
        $useCaseName[] = $row['use_case_name'];
    }
}

if (!empty($resultCreatedBy)) {
    while ($row = mysqli_fetch_assoc($resultCreatedBy)) {
        $createdID = $row['created_id'];
        $username = $row['username'];
    }
}

echo '<table border="1.0">';
echo '<tr>';
echo '<th colspan="100">'.implode(',', $favName).'</th>';
echo '</tr>';
echo '<tr>';
echo '<td>';
echo '<button type="button">X</button>';
echo '<strong> Use Case Name</strong>';
echo '</td>';
//echo '<td><strong>Generate List</strong></td>';
echo '<td><strong>Created By</strong></td>';
echo '<td><strong>Date Created</strong></td>';
echo '</tr>';
echo '<tr>';
echo '<td>';
    foreach($ucID as $index => $value) {
        echo '<input type="checkbox" name="placeholder" value="placeholder">';
        echo '<a href="../query_tests/usecase.php?id='.$ucID[$index].'" class="link">'.$useCaseName[$index];
        echo '<br>';
    }
echo '</td>';
/*echo '<td>';
    foreach($ucID as $index => $value) {
        echo '<button type="button">Vendor</button><button type="button">Product</button><button type="button">Search Terms</button>';
        echo '<br>';
    } 
echo '</td>'; */
echo '<td>'.$username.'</td>';
echo '<td>'.$createdAt.'</td>';
echo '</tr>';
echo '</table>';

?>
<style>
    .link {
        color: blue;
        text-decoration: none; 
    }

    .link:visited {
        color: purple;
    }
</style>


<?php
/*
$favID = implode(',', $favID);
$favName = implode(',', $favName);
echo $favID;
echo '<br><br>';
echo $favName;
*/


















/*
$sql = "SELECT use_case_unique_id
FROM `use_case_log` 
WHERE submitted_by = 34
AND query_no = (SELECT MAX(query_no) 
FROM `use_case_log` 
WHERE submitted_by = 34);";
$result = mysqli_query($conn, $sql);

if(!empty($result)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $reQuery[] = $row['use_case_unique_id'];
    }
}

$indexString = implode(',', $reQuery);

$query = "SELECT * FROM use_case WHERE uc_id IN (" . $indexString . ")"; 
$result = mysqli_query($conn, $query);

$ucIDValue = [];
$ucNameValue = [];
$ucDescriptionValue = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $ucIDValue[] = $row['uc_id'];
        $ucNameValue[] = $row['use_case_name'];
        $ucDescriptionValue[] = $row['use_case_description'];
    }
}
*/

/*
$sql = "SELECT join_favorites_user.user_id userID,
    join_favorites_user.fav_id listIDTech,
    favorites_item.tech_id techID,
    favorites.fav_name favName
    FROM favorites_item
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN join_favorites_user
    ON favorites.fav_id = join_favorites_user.fav_id
    WHERE join_favorites_user.user_id = 34
    AND favorites_item.tech_id IS NOT NULL
    ORDER BY favName";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    $listIDTech = [];
    while($row = mysqli_fetch_assoc($result)) {
        $listIDTech[] = $row['listIDTech'].'<br>';
    }
    $listIDTech = array_unique($listIDTech);
}

$listIDTechCleaned = array_map(function($value) {
    return str_replace('<br>', '', $value);
}, $listIDTech);

$listIDTechString = implode(',', $listIDTechCleaned);

// List Name
$sql = "SELECT favorites.fav_id,
    GROUP_CONCAT(DISTINCT CONCAT(favorites.fav_name, '<br>')
    ORDER BY favorites.fav_name SEPARATOR '') AS listName
    FROM favorites
    WHERE favorites.fav_id IN ($listIDTechString)
    GROUP BY favorites.fav_id";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if ($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $listName[] = $row['listName'];
        $listNumber[] = $row['fav_id'];
    }
}

// Created By
$sql = "SELECT favorites.fav_id,
        GROUP_CONCAT(DISTINCT CONCAT(favorites.created_id, '<br>') 
        ORDER BY favorites.fav_name SEPARATOR '') AS createdBy
        FROM favorites
        WHERE favorites.fav_id IN ($listIDTechString)
        GROUP BY favorites.fav_id";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if ($resultCheck > 0) {
    $allCreatedIds = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if (isset($row['createdBy'])) {
            $createdBy = explode('<br>', $row['createdBy']);
            $allCreatedIds = array_merge($allCreatedIds, $createdBy);
        }
    }

    $allCreatedIds = array_values($allCreatedIds);

    $sql = "SELECT user.id, user.username FROM user";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);

    if ($resultCheck > 0) {
        $usernameArray = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $usernameArray[$row['id']] = $row['username'];
        }

        foreach ($allCreatedIds as $createdId) {
            if (isset($usernameArray[$createdId])) {
                $createdBy1[] = $usernameArray[$createdId] . "<br>";
            }
        }
    }
}

// Shared By
$sql = "SELECT favorites.fav_id,
        GROUP_CONCAT(DISTINCT CONCAT(join_favorites_user.adder_id, '<br>') 
        ORDER BY join_favorites_user.adder_id SEPARATOR '') AS sharedBy
        FROM favorites
        INNER JOIN join_favorites_user
        ON favorites.fav_id = join_favorites_user.fav_id
        WHERE favorites.fav_id IN ($listIDTechString)
        GROUP BY favorites.fav_id";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if ($resultCheck > 0) {
    $allSharedIds = [];

    while ($row = mysqli_fetch_assoc($result)) {
        if (isset($row['sharedBy'])) {
            $sharedBy = explode('<br>', $row['sharedBy']);
            $allSharedIds = array_merge($allSharedIds, $sharedBy);
        }
    }

    $allSharedIds = array_values($allSharedIds);

    $sql = "SELECT user.id, user.username FROM user";
    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);

    if ($resultCheck > 0) {
        $usernameArray = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $usernameArray[$row['id']] = $row['username'];
        }

        foreach ($allSharedIds as $sharedId) {
            if (isset($usernameArray[$sharedId])) {
                $sharedBy1[] = $usernameArray[$sharedId] . "<br>";
            }
        }
    }
}

// Created On
$sql = "SELECT favorites.fav_id,
    GROUP_CONCAT(DISTINCT CONCAT(favorites.created_at, '<br>')
    ORDER BY favorites.created_at SEPARATOR '') AS createdOn
    FROM favorites
    WHERE favorites.fav_id IN ($listIDTechString)
    GROUP BY favorites.fav_id";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if ($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $createdOn[] = $row['createdOn'];
    }
}

// Techstack Names
$sql = "SELECT favorites.fav_id,
    GROUP_CONCAT(DISTINCT CONCAT(techstack_name.techstack_name, '<br>')
    ORDER BY favorites.created_at SEPARATOR '') AS techstackName
    FROM techstack_name
    INNER JOIN favorites_item
    ON techstack_name.tech_id = favorites_item.tech_id
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    WHERE favorites.fav_id IN ($listIDTechString)
    GROUP BY favorites.fav_id";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if ($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $techstackName[] = $row['techstackName'];
    }
}

// Existing Users
$sql = "SELECT favorites.fav_id,
    GROUP_CONCAT(DISTINCT CONCAT(join_favorites_user.user_id, '<br>')
    ORDER BY join_favorites_user.user_id SEPARATOR '') AS existingUsers
    FROM favorites_item
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN join_favorites_user
    ON favorites_item.fav_id = join_favorites_user.fav_id
    WHERE favorites.fav_id IN ($listIDTechString)
    GROUP BY favorites.fav_id";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);
$techIDsByFavID = array();

if ($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $existingUsers[] = $row['existingUsers'];
        $techIDsByFavID[] = $row['fav_id'];
    }
}

$sql = 'SELECT user.id, user.username FROM user';
$result4 = mysqli_query($conn, $sql);
$resultCheck4 = mysqli_num_rows($result4);

if ($resultCheck4 > 0) {
    while ($row = mysqli_fetch_assoc($result4)) {
        $userID[] = $row['id'];
        $username1[] = $row['username'];
    }
}

$existingUsersWithUsernames = [];
foreach ($existingUsers as $users) {
    $userIds = explode('<br>', $users);
    $usernames = [];
    foreach ($userIds as $userId) {
        $index = array_search($userId, $userID);
        if ($index !== false) {
            $usernames[] = $username1[$index];
        }
    }
    $existingUsersWithUsernames[] = implode(', ', $usernames);
}

echo '<p><strong>Techstack Summary</strong></p>';

echo "<form action='#' method='POST' id='mainForm'>"; 
echo '<table border="1">';
echo '<tr>';
echo '<th>List Name</th>';
echo '<th>Created By</th>';
echo '<th>Created On</th>';
echo '<th>Shared By</th>';
echo '<th>Techstack Name</th>';
echo '<th>Existing Users</th>';
echo '<th>';
echo '<label for="userFavoritesList">Add / Remove User</label><br>';
echo '<select name="userFavoritesList" id="userFavoritesList">';

$userFavoritesList = userArrayDropdown($result5, $resultCheck5);

//var_dump($userFavoritesList);

if(!empty($userFavoritesList)) {
     foreach($userFavoritesList as $favorite) {
         echo "<option value='$favorite[0]'>$favorite[1]</option>";
     }
     echo '</select>';
}
echo '</select><br>';
echo '<div>';
echo '<button type="submit" name="addUser" value="addUser">Add</button>';
echo '<button type="submit" name="removeUser" value="removeUser">Remove</button>';
echo '</div>';
echo '</th>';
echo '</tr>';

$techIDsByFavID = [];

for ($i = 0; $i < $resultCheck; $i++) {
    echo '<tr>';
    echo '<td>' . $listName[$i] . '</td>';
    echo '<td>' . $createdBy1[$i] . '</td>';
    $cleanDate = str_replace('<br>', '', $createdOn[$i]);
    $date = new DateTime($cleanDate);
    $formattedDate = $date->format('d-M-Y');
    echo '<td>' . $formattedDate . '</td>';
    echo '<td>' . $sharedBy1[$i] . '</td>';
    echo '<td>' . $techstackName[$i] . '</td>';
    echo '<td>' . $existingUsersWithUsernames[$i] . '</td>';
    echo '<td><input type="checkbox" name="addRemoveUser[]" value="' . $listNumber[$i] . '" data-userid="' . $listNumber[$i] . '"></td>';

    echo '</tr>';
}

$newListNumber = ($_POST['addRemoveUser']);
print_r($newListNumber).'<br>';
$newListNumber = implode($newListNumber);
print $newListNumber;

$listNumber = implode($listNumber);
//echo $listNumber.'<br>';

//print $listNumber;
//echo $listNumber.'<br>';
//echo $userid;

echo '</table>';
echo '</form>';


//$listNumber = mysqli_real_escape_string($conn, $listNumber);
//$listNumber = substr($listNumber, 0, 10);
//$userid = mysqli_real_escape_string($conn, $userid);
if (isset($_POST['addUser'])) {
    if (isset($_POST['addRemoveUser'])) {
        foreach ($_POST['addRemoveUser'] as $selectedUserID1) {
            $selectedFavID1 = $_POST['userFavoritesList']; 
            $selectedFavID1 = intval($selectedFavID1);
            echo $selectedUserID1;
            $sql7 = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) VALUES ($selectedUserID1, $selectedFavID1, $userid)";
            mysqli_query($conn, $sql7);
            $sql8 = "SELECT MAX(join_favorites_user.jfu_id) AS jfu_id FROM join_favorites_user WHERE adder_id = $userid";
            $result = mysqli_query($conn, $sql8);
            while ($row = mysqli_fetch_assoc($result)) {
                $jfu_id = $row['jfu_id'];
            }
            $sql9 = "INSERT INTO j_join_favorites_user_adder (jfu_id, adder_id) VALUES ('$jfu_id', $userid)";
            mysqli_query($conn, $sql9);
        }
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}
*/

/*


if(isset($_POST['removeUser'])) {
    if(isset($_POST['addRemoveUser'])) {
        foreach($_POST['addRemoveUser'] as $selectedUserID) {
            $sql = "DELETE FROM join_favorites_user WHERE fav_id = $listNumber AND user_id = $selectedUserID";
            mysqli_query($conn, $sql);
        }
    }
}
*/

/*
var_dump($existingUsers5);

if(isset($_POST['addUser'])) {
    if(isset($_POST['addRemoveUser'])) {
        foreach($_POST['addRemoveUser'] as $selectedUserID) {
            $sql = "INSERT INTO join_favorites_user (fav_id, user_id, adder_id) VALUES (?, ?, 34)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $techIDsByFavID, $selectedUserID);
            
            foreach($_POST['addRemoveUser'] as $selectedUserID) {
                $stmt->execute();
            }
         
        }
    }
}
//$sqlList = "INSERT INTO join_favorites_user (fav_id, user_id) VALUES ($maxFavID, $userid)";

if(isset($_POST['removeUser'])) {
    if(isset($_POST['addRemoveUser'])) {
        foreach($_POST['addRemoveUser'] as $selectedUserID) {
            $sql = "DELETE FROM join_favorites_user WHERE fav_id = $techIDsByFavID AND user_id = $selectedUserID";
            mysqli_query($conn, $sql);
        }
    }
}



*/





//print_r($usernameArray);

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
                
                $result = mysqli_query($conn, $sql);
                
                while($row3 = mysqli_fetch_assoc($result)) {
                    $status[] = $row3['csv_values'].'<br>';
                }
*/

//print_r($listIDTech);

/*
$sql = "SELECT 
CONCAT(favorites.fav_id, '-', techstack_name.tech_id) AS favTechCombined,
GROUP_CONCAT(DISTINCT CONCAT(favorites.created_id, '<br>')
ORDER BY favorites.created_id SEPARATOR '')
AS createdBy,
techstack_name.tech_id AS techID,
techstack_name.techstack_name AS techstackName, 
favorites_item.tech_id AS techID,
favorites.fav_id AS favorite, 
favorites.fav_name AS listName, 
favorites.created_id AS createdBy,
favorites.created_at AS createdOn,
join_favorites_user.user_id AS favID,
join_favorites_user.adder_id AS adder,
join_user_grp.grp_id,
join_user_grp.user_id,
user.username AS username
FROM 
techstack_name
INNER JOIN favorites_item 
ON techstack_name.tech_id = favorites_item.tech_id
INNER JOIN favorites 
ON favorites_item.fav_id = favorites.fav_id
INNER JOIN join_favorites_user 
ON favorites.fav_id = join_favorites_user.fav_id
INNER JOIN user 
ON join_favorites_user.user_id = user.id
INNER JOIN join_user_grp 
ON user.id = join_user_grp.user_id
WHERE favorites_item.tech_id IS NOT NULL
AND join_favorites_user.user_id = 34
AND join_user_grp.grp_id = 1
GROUP BY favTechCombined
ORDER BY favorites.fav_name";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $listName[] = $row['listName'];
        $createdBy[] = $row['createdBy'];
        $createdOn[] = $row['createdOn'];
        $techstackName[] = $row['techstackName'];
    }
}


*/


/*
$sql = "SELECT 
CONCAT(favorites.fav_id, '-', techstack_name.tech_id) AS favTechCombined,
techstack_name.tech_id AS techID,
techstack_name.techstack_name AS techName, 
favorites.fav_id AS favorite, 
favorites.fav_name AS favName, 
favorites.created_id AS createdBy,
favorites.created_at AS createdDate,
join_favorites_user.user_id AS favID,
join_favorites_user.adder_id AS adder,
join_user_grp.grp_id,
join_user_grp.user_id,
user.username AS username
FROM 
techstack_name
INNER JOIN favorites_item 
ON techstack_name.tech_id = favorites_item.tech_id
INNER JOIN favorites 
ON favorites_item.fav_id = favorites.fav_id
INNER JOIN join_favorites_user 
ON favorites.fav_id = join_favorites_user.fav_id
INNER JOIN user 
ON join_favorites_user.user_id = user.id
INNER JOIN join_user_grp 
ON user.id = join_user_grp.user_id
WHERE join_user_grp.user_id = 34
AND join_user_grp.grp_id = 1
AND techstack_name.tech_id IS NOT NULL
GROUP BY favTechCombined
ORDER BY favorites.fav_name";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

echo "<br><br>";

$adder = array(); // Initialize $adder as an empty array

if ($resultCheck > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $favName[] = $row['favName'];
        $createdBy[] = $row['createdBy'];
        $createdDate[] = $row['createdDate'];
        $adder[] = $row['adder'];
        $techName[] = $row['techName'];
    }
} 

$sql = "SELECT id, username FROM user";
$result1 = mysqli_query($conn, $sql);
$resultCheck1 = mysqli_num_rows($result1);

if ($resultCheck1 > 0) {
    while ($row = mysqli_fetch_assoc($result1)) {
        $userIDArray[] = $row['id'];
        $usernameArray[] = $row['username'];
    }
}

$addedByArray = array_combine($userIDArray, $usernameArray);

// Initialize an array to store the associated usernames for each value in $adder
$addedByUsernames = array();

// Loop through $adder array to find corresponding usernames
foreach ($adder as $adderValue) {
    if (isset($addedByArray[$adderValue])) {
        $addedByUsernames[] = $addedByArray[$adderValue];
    } else {
        $addedByUsernames[] = "Username not found";
    }
}
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////



$createdByArray = array_combine($userIDArray, $usernameArray);

// Initialize an array to store the associated usernames for each value in $adder
$createdByUsernames = array();

// Loop through $adder array to find corresponding usernames
foreach ($createdBy as $createdByValue) {
    if (isset($createdByArray[$createdByValue])) {
        $createdByUsernames[] = $createdByArray[$createdByValue];
    } else {
        $createdByUsernames[] = "Username not found";
    }
}

// Output the associated usernames
echo '<strong>List Name: </strong>';
echo print_r($favName);
echo '<br>';
echo '<strong>Created By: </strong>';
print_r($createdByUsernames);
echo '<br>';
echo '<strong>Created On: </strong>';
print_r($createdDate);
echo '<br>';
echo '<strong>Shared By: </strong>';
print_r($addedByUsernames);
echo '<br>';
echo '<strong>Techstack Name: </strong>';
print_r($techName);







//print_r($userArray);



//$userArray = array_combine($userTableIDs, $userTableUsernames);
//print_r($userArray);
echo '<br><br>';


//array_keys($userTableIDs);


//$intersectedArray = array_intersect_assoc($adder, $userArray);
//print_r($intersectedArray);


//print_r($userArray);

//echo $favID_username[$favID];
 
*/
/*
$sql = "SELECT techstack_name.tech_id,
    techstack_name.techstack_name,
    favorites.fav_id favorite, 
    favorites.fav_name, 
    favorites_item.uc_id favs, 
    join_favorites_user.user_id,
    join_user_grp.grp_id,
    join_user_grp.user_id
    FROM techstack_name
    INNER JOIN favorites_item
    ON techstack_name.tech_id = favorites_item.tech_id
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN join_favorites_user
    ON favorites.fav_id = join_favorites_user.fav_id
    INNER JOIN j_join_favorites_user_adder
    ON join_favorites_user.jfu_id = j_join_favorites_user_adder.jfu_id
    INNER JOIN user
    ON j_join_favorites_user_adder.adder_id = user.id
    INNER JOIN join_user_grp
    ON user.id = join_user_grp.user_id
    WHERE join_user_grp.user_id 
    IN (" . $user . ")
    AND join_user_grp.grp_id
    IN (" . $grp . ")
    AND favorites_item.uc_id IS NOT NULL
    GROUP BY favs";
    */


/*
// Fetch data from database and populate arrays
list($userIDs2) = techType($result, $resultCheck);

// Define the function to fetch data from database and populate arrays
function techType($result, $resultCheck)
{ 
    $techIDs = [];
    $techNames = [];
    $favIDs = [];
    $favNames = [];
    $ucIDs = [];
    $userIDs = [];
    $grpIDs = [];
    $userIDs2 = [];
    
    if($resultCheck > 0) {
        while($row = mysqli_fetch_assoc($result)) {
          /*  $techIDs[] = $row['techID'];
            $techNames[] = $row['techName'];
            $favIDs[] = $row['favID'];
            $favNames[] = $row['favName'];
            $ucIDs[] = $row['ucID'];
            $userIDs[] = $row['userID'];
            $grpIDs[] = $row['grpID'];  
            $userIDs2[] = $row['userID2'];
        }
    }
    return array($userIDs2);
}

// Proceed with the rest of your code...

// Now you can proceed with your code...

$techIDsByFavID = array();
for ($i = 0; $i < count($favIDs); $i++) {
    $favID = $favIDs[$i]; 
    $techID = $techIDs[$i]; // Correct variable name
    if (!isset($techIDsByFavID[$favID])) {
        $techIDsByFavID[$favID] = array();
    }
    $techIDsByFavID[$favID][] = $techID; // Correct variable name
}

echo '<p><strong>Product Lists</strong></p>';
echo '<table>'; // Start the HTML table
echo '<tr>'; // Start a table row for the headers
echo '<th>List Name</th>'; // Header for column1
echo '<th>Product Names</th>'; // Header for column2
echo '</tr>'; // End the table row for headers

// Assuming $productName is defined elsewhere in your code
foreach ($techIDsByFavID as $favID => $products) {
    if (!empty(array_filter($products, function($prod) { return $prod !== null; }))) {
        echo '<tr>'; // Start a new table row for each $fav
        echo '<td>' . $favID . '</td>'; // Output the value of column1
        echo '<td>'; // Start a new table cell for column2
        foreach ($products as $index => $prod) {
            // Assuming $productName is defined somewhere else in your code
            $productNameToShow = isset($productName[$index]) ? $productName[$index] : ''; 
            if ($prod !== null) {
                echo '<a href="' . $prod . '">' . $productNameToShow . '</a><br>'; // Output the values of column2
            }
        }
        echo '</td>'; // End the table cell for column2
        echo '</tr>'; // End the table row
    }
}
echo '</table>';

$sql = "SELECT 
CONCAT(favorites.fav_id, '-', techstack_name.tech_id) AS favTechCombined,
user.id
FROM techstack_name
INNER JOIN favorites_item 
ON techstack_name.tech_id = favorites_item.tech_id
INNER JOIN favorites 
ON favorites_item.fav_id = favorites.fav_id
INNER JOIN join_favorites_grp
ON favorites.fav_id = join_favorites_grp.favorite_id
INNER JOIN grp
ON join_favorites_grp.grp_id = grp.grp_id
INNER JOIN join_user_grp
ON grp.grp_id = join_user_grp.grp_id
LEFT JOIN user
ON join_user_grp.user_id = user.id";

// favorite_item = 16
// favorites = 9
// join_favorites_user = 9 (80, 83, 84, 100, 101, 102, 103, 104, 105) 
80, 83, 84, 85, 86, 100 - 115
// j_join_favorites_user_adder = 2 (83, 84)
// user = 

$result1 = mysqli_query($conn, $sql);
$resultCheck1 = mysqli_num_rows($result1);
//echo $resultCheck1;

if($resultCheck1 > 0) {
    while($row = mysqli_fetch_assoc($result1)) {
        echo $row['favTechCombined'].' : '; 
        echo $row['id'].'<br>'; 
        //echo $row['adder_id'].'<br>'; 
    }
}

*/

/*
// List name
$sql = "SELECT use_case.uc_id,
    use_case.use_case_name,
    favorites.fav_id favorite, 
    favorites.fav_name, 
    favorites_item.uc_id favs, 
    join_favorites_user.user_id
    FROM use_case
    INNER JOIN favorites_item
    ON use_case.uc_id = favorites_item.uc_id
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN join_favorites_user
    ON favorites.fav_id = join_favorites_user.fav_id
    INNER JOIN j_join_favorites_user_adder
    ON join_favorites_user.jfu_id = j_join_favorites_user_adder.jfu_id
    INNER JOIN user
    ON j_join_favorites_user_adder.adder_id = user.id
    INNER JOIN join_user_grp
    ON user.id = join_user_grp.user_id
    GROUP BY favs
    AND favs IS NOT NULL";


$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);


$listNameArray = [];
if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $listNameArray[$row['favorite']] = $row['fav_name'];
    }
}

echo '<br><br>';
foreach($listNameArray as $key => $value) {
    echo 'List Name: ' . $value . '<br>';
}

// Created By
$sql = "SELECT use_case.uc_id,
    use_case.use_case_name,
    favorites.fav_id favorite, 
    favorites_item.uc_id favs, 
    favorites_item.created_by,
    user.username
    FROM use_case
    INNER JOIN favorites_item
    ON use_case.uc_id = favorites_item.uc_id
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN user
    ON favorites.created_id = user.id
    INNER JOIN join_user_grp
    ON user.id = join_user_grp.user_id
    GROUP BY favs
    AND favs IS NOT NULL";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$createdByArray = [];
if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $createdByArray[$row['favorite']] = $row['username'];
    }
}

echo '<br><br>';
foreach($createdByArray as $key => $value) {
    echo $value . '<br>';
}

// Created on (date)
$sql = "SELECT use_case.uc_id,
    use_case.use_case_name,
    favorites.fav_id favorite, 
    favorites_item.uc_id favs, 
    favorites_item.created_by,
    favorites.created_at,
    user.username
    FROM use_case
    INNER JOIN favorites_item
    ON use_case.uc_id = favorites_item.uc_id
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN user
    ON favorites.created_id = user.id
    INNER JOIN join_user_grp
    ON user.id = join_user_grp.user_id
    GROUP BY favs
    AND favs IS NOT NULL";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$createdAtArray = [];
if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $createdAtArray[$row['favorite']] = $row['created_at'];
    }
}

echo '<br><br>';
foreach($createdAtArray as $key => $value) {
    echo $value . '<br>';
}

// Use case names
$sql = "SELECT use_case.uc_id,
    use_case.use_case_name,
    favorites.fav_id favorite, 
    favorites_item.uc_id favs, 
    favorites_item.created_by,
    favorites.created_at,
    user.username
    FROM use_case
    INNER JOIN favorites_item
    ON use_case.uc_id = favorites_item.uc_id
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN user
    ON favorites.created_id = user.id
    INNER JOIN join_user_grp
    ON user.id = join_user_grp.user_id
    GROUP BY favs
    AND favs IS NOT NULL";

    $result = mysqli_query($conn, $sql);
    $resultCheck = mysqli_num_rows($result);

    $usecaseNameArray = [];
    if($resultCheck > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $usecaseNameArray[$row['favorite']] = $row['use_case_name'];
        }
    }

    echo '<br><br>';
    foreach($usecaseNameArray as $key => $value) {
        echo $value . '<br>';
    }

    // Added by
$sql = "SELECT use_case.uc_id,
    use_case.use_case_name,
    favorites.fav_id favorite, 
    favorites_item.uc_id favs, 
    favorites_item.created_by,
    favorites.created_at,
    adder_id,
    user.username
    FROM use_case
    INNER JOIN favorites_item
    ON use_case.uc_id = favorites_item.uc_id
    INNER JOIN favorites
    ON favorites_item.fav_id = favorites.fav_id
    INNER JOIN join_favorites_user
    ON favorites.fav_id = join_favorites_user.fav_id
    INNER JOIN j_join_favorites_user_adder
    ON join_favorites_user.jfu_id = j_join_favorites_user_adder.jfu_id
    INNER JOIN user
    ON j_join_favorites_user_adder.adder_id = user.id
    INNER JOIN join_user_grp
    ON user.id = join_user_grp.user_id
    GROUP BY favs
    AND favs IS NOT NULL";

$result = mysqli_query($conn, $sql);
$resultCheck = mysqli_num_rows($result);

$sharedByArray = [];
if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $sharedByArray[$row['favorite']] = $row['username'];
    }
}

echo '<br><br>';
foreach($sharedByArray as $key => $value) {
    echo $value . '<br>';
}

if($resultCheck > 0) {
    while($row = mysqli_fetch_assoc($result)) {
            foreach($adder as $add) {
                for($i = 0; $i < $resultCheck; $i++) {
                    $userTableIDs[] = $row['id'];
                    $userTableUsernames[] = $row['username'];
                    echo $adder[$i];
                }
            }
    }
}

*/ 