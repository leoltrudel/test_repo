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

$subUCIDTechID = [];
foreach ($usecaseID as $ucIDIndex => $ucIDValue) {
    $subUCIDTechID[] = [$ucIDValue => $techstackID[$ucIDIndex]];
}

$subUCIDTechIDUnique = [];
foreach ($subUCIDTechID as $unqiueValue) {
    if (!in_array($unqiueValue, $subUCIDTechIDUnique)) {
        $subUCIDTechIDUnique[] = $unqiueValue;
    }
}

$printedKeys = [];

foreach ($subUCIDTechIDUnique as $uniqueArray) {
    foreach ($uniqueArray as $key => $value) {
        if (!in_array($key, $printedKeys)) {
            echo "<p><strong>$key:</strong></p>";
            $printedKeys[] = $key; 
        }
        echo "<ul>";
        echo "<li>$value</li>";
        echo "</ul>";
    }
}
