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
        $useCaseName[] = $row['use_case_name'];
        $techstackID[] = $row['tech_id'];
        $techstackName[] = $row['techstack_name'];
        $vendorID[] = $row['com_id'];
        $vendorName[] = $row['com_name'];
        $productID[] = $row['prod_id'];
        $productName[] = $row['product_name'];
    }
}

$ucIDTechID = [];
foreach ($usecaseID as $key => $value) {
    $ucIDTechID[] = [$value => $techstackID[$key]];
}

$ucIDTechIDUnique = [];
foreach ($ucIDTechID as $value) {
    if (!in_array($value, $ucIDTechIDUnique)) {
        $ucIDTechIDUnique[] = $value;
    }
}

$techstackProductMap = [];
foreach ($techstackID as $index => $value) {
    if (!isset($techstackProductMap[$value])) {
        $techstackProductMap[$value] = [];
    }
    $techstackProductMap[$value][] = $productID[$index];
}

$techstackVendorMap = [];
foreach ($techstackID as $index => $value) {
    if (!isset($techstackVendorMap[$value])) {
        $techstackVendorMap[$value] = [];
    }
    $techstackVendorMap[$value][] = $vendorID[$index];
}


$outputArray = [];
//$techstackCounter = 1; 
$usecaseCounter = 1; 

print_r($ucIDTechIDUnique);

foreach ($ucIDTechIDUnique as $key => $subArray) {
    echo '<div class="use-case-container">';
    
    foreach ($subArray as $subKey => $value) {
        if (!in_array($subKey, $outputArray)) {
           // $techstackCounter = 1;
            echo 'Use Case '.$usecaseCounter.': ';
            echo '<a href="usecase.php?id='.$subKey.'">'.$useCaseName[array_search($subKey, $usecaseID)].'</a><br>';
            $outputArray[] = $subKey;
            echo '<br>';
            $usecaseCounter++;
        }
    }
    
    echo '<table border="1" cellpadding="5" class="use-case-table">';
    echo '<tr><th>Techstack</th><th>Product</th><th>Vendor</th></tr>'; 
    echo '<tr><td rowspan="' . count($techstackProductMap[$value]) . '" class="techstack-cell">' . $techstackName[array_search($value, $techstackID)] . '</td>';
    if (isset($techstackProductMap[$value])) {
        $displayedProducts = [];
        foreach ($techstackProductMap[$value] as $index => $prodID) {
            if (!in_array($prodID, $displayedProducts)) {
                echo '<td><a href="product.php?id='.$prodID.'">'.$productName[array_search($prodID, $productID)].'</a></td>';
                echo '<td><a href="vendor.php?id='.$techstackVendorMap[$value][$index].'">'.$vendorName[array_search($techstackVendorMap[$value][$index], $vendorID)].'</a></td>';
                echo '</tr>';
                $displayedProducts[] = $prodID;
            }
        }
    }
    echo '</table>';
  //  $techstackCounter++; 
    echo '</div>'; 
}







?>
<style>
    .use-case-container {
        background-color: lightblue;
        /*color: white; /* Optionally change text color to white for better readability */
        padding: 10px; /* Add padding for better spacing */
        margin-bottom: 20px; /* Add margin to separate containers */
    }

    .use-case-table {
    background-color: lightblue; /* Set the background color of the table */
    }

    .techstack-cell {
    background-color: lightblue; /* Set the background color of the techstack cell */
    }

</style>