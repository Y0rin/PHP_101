<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yann Cafe Inventory List</title>
    <style>
        .invTable{
            width: 75%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial, Helvetica, sans-serif;
        }
        .invTable th, .invTable td{
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        .invTable th{
            background-color: #000000ff;
            color: white;
            text-transform: uppercase;
        }
    </style>
</head>
<body style="background-color: black; color:white" >
<h1 style="text-align: center; font-weight:bold ">Yann Cafe Inventory List</h1>
<?php

# Define categories
$F = "Flavoring";
$D = "Dairy";
$CB = "Coffee Beans";
$Pst = "Pastries";


# Measurements in Litres, Gallons, Pounds
$l = "Litres";
$g = "Gallons";
$p = "Pounds";
$u = "Units";

# Inventory Array: Name, Category, Price, Quantity, Measurement, Expiry Date
$Inventory = array(

    # Flavorings
    array("Strawberry Syrup", $F, 12.99, 25, $l, "2026-05-01"),
    array("Vanilla Syrup", $F, 11.99, 30, $l, "2026-06-15"),
    array("Chocolate Syrup", $F, 13.49, 20, $l, "2026-07-20"),
    array("Caramel Syrup", $F, 14.29, 15, $l, "2026-08-10"),
    
    # Dairy Products
    array("WholeMilk", $D, 3.49, 50, $g, "2026-04-30"),
    array("SkimMilk", $D, 3.29, 40, $g, "2026-05-15"),
    array("AlmondMilk", $D, 4.19, 35, $g, "2026-06-01"),
    array("OatMilk", $D, 4.49, 25, $g, "2026-07-05"),
    array("SoyMilk", $D, 4.09, 30, $g, "2026-08-12"),
    array("CoconutMilk", $D, 4.59, 20, $g, "2026-09-20"),
    
    # Coffee Beans
    array("Hazelnut Coffe Beans", $CB, 15.99, 10, $p, "2026-10-15"),
    array("Ethiopian Coffee Beans", $CB, 18.49, 12, $p, "2026-11-25"),
    array("Colombian Coffee Beans", $CB, 16.99, 8, $p, "2026-12-30"),
    array("Sumatra Coffee Beans", $CB, 17.49, 14, $p, "2027-01-10"),
    array("Kenyan Coffee Beans", $CB, 19.29, 9, $p, "2027-02-20"),
    array("Guatemalan Coffee Beans", $CB, 16.49, 11, $p, "2027-03-15"),
    array("Brazilian Coffee Beans", $CB, 15.49, 13, $p, "2027-04-25"),
    array("Costa Rican Coffee Beans", $CB, 18.99, 7, $p, "2027-05-30"),
    array("Turkish Coffee Beans", $CB, 20.49, 6, $p, "2027-06-18"),
    array("Arabica Coffee Beans", $CB, 21.99, 5, $p, "2027-07-22"),

    # Pastries
    array("Croissant", $Pst, 2.99, 50, $u, "2026-04-28"),
    array("Muffin", $Pst, 3.49, 40, $u, "2026-04-29"),
    array("Bagel", $Pst, 1.99, 60, $u, "2026-04-30"),
    array("Danish", $Pst, 3.99, 30, $u, "2026-05-01"),
    array("Scone", $Pst, 2.49, 45, $u, "2026-05-02"),
    array("Eclair", $Pst, 4.49, 25, $u, "2026-05-03"),
    array("Cupcake", $Pst, 2.79, 35, $u, "2026-05-04"),
    array("Tart", $Pst, 3.59, 20, $u, "2026-05-05"),
    array("Brownie", $Pst, 2.89, 55, $u, "2026-05-06"),
    array("Cookie", $Pst, 1.49, 70, $u, "2026-05-07"),
    array("Pie Slice", $Pst, 4.99, 15, $u, "2026-05-08"),
    array("Cinnamon Roll", $Pst, 3.29, 40, $u, "2026-05-09" ),
    array("cheesecake", $Pst, 5.49, 10, $u, "2026-05-10" ),
    array("Chocolate Cake", $Pst, 5.99, 12, $u, "2026-05-11" ),
    array("Lemon Bar", $Pst, 3.19, 30, $u, "2026-05-12" )
);
?>

<table class="invTable">
<thead>
    <tr>
        <th>Item Name</th>
        <th>Category</th>
        <th>Price per Unit ($)</th>
        <th>Quantity</th>
        <th>Measurement</th>
        <th>Expiry Date</th>
    </tr>
</thead>
<tbody>
<?php

foreach ($Inventory as $item) {
    echo "<tr>";
    foreach ($item as $attribute) {
        echo "<td>" . htmlspecialchars($attribute) . "</td>";
    }
    echo "</tr>";
}
?>
</tbody>
</table>

</body>
</html>
