
<?php
$server = "localhost";
$dbUsername = "root";
$dbPassword = "";
$dbName = "myfirstdatabase";

$conn = mysqli_connect($server, $dbUsername, $dbPassword, $dbName);

if(!$conn) {
    die("Connection failed" . mysqli_connect_error());
}

$sqlMasterQuery = "SELECT * 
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
$sqlMasterQuery = mysqli_query($conn, $sqlMasterQuery);

$nestedArray = [];
$uniqueCheck = [];
$usecaseName = []; 

if (!empty($sqlMasterQuery)) {
    while ($row = mysqli_fetch_assoc($sqlMasterQuery)) {
        $usecaseID = $row['uc_id'];
        $usecaseName[$usecaseID] = $row['use_case_name']; 
        $techstackID = $row['tech_id'];
        $techstackName[$techstackID] = $row['techstack_name'];
        $verified[$techstackID] = $row['verified'];
        $productID = $row['prod_id'];
        $productName[$productID] = $row['product_name'];
        $vendorID = $row['com_id'];
        $vendorName[$vendorID] = $row['com_name'];

        $uniqueKey = "$usecaseID-$techstackID-$productID-$vendorID";
        if (!isset($uniqueCheck[$uniqueKey])) {
            $uniqueCheck[$uniqueKey] = true;
            if (!isset($nestedArray[$usecaseID])) {
                $nestedArray[$usecaseID] = [];
            }
            if (!isset($nestedArray[$usecaseID][$techstackID])) {
                $nestedArray[$usecaseID][$techstackID] = [];
            }
            if (!isset($nestedArray[$usecaseID][$techstackID][$productID])) {
                $nestedArray[$usecaseID][$techstackID][$productID] = [];
            }
            $nestedArray[$usecaseID][$techstackID][$productID][] = $vendorID;
        }
    }
}

foreach ($nestedArray as $usecaseID => $techstacks) {
    echo '<div style="background-color: lightblue; padding: 10px; margin-bottom: 10px;">';
    echo '<a href="usecase.php?id=' . $usecaseID . '">' . $usecaseName[$usecaseID] . '</a>';
    echo '<br><br>';
    echo '<table border="1";>';
    echo '<th>Techstack</th>';
    echo '<th>Verified</th>';
    echo '<th>Product</th>';
    echo '<th>Vendor</th>';
    foreach ($techstacks as $techstackID => $products) {
        echo '<tr>';
        echo '<td rowspan="' . count($products) . '"> ' . $techstackName[$techstackID] . '</td>';
        echo '<td rowspan="' . count($products) . '">';
        if ($verified[$techstackID] == 1) {
            echo "Yes";
        } else {
            echo "No";
        }
        echo '</td>';
        foreach ($products as $productID => $vendors) {
            echo '<td><a href="product.php?id=' . $productID . '">' . $productName[$productID] . '</a></td>';
            foreach ($vendors as $vendorID) {
                echo '<td><a href="vendor.php?id=' . $vendorID .'">' . $vendorName[$vendorID] .'</a></td>';
                echo '</tr>';
            }
        }
    }
    echo '</table>';
    echo '</div>';
    echo '<br>';
}




