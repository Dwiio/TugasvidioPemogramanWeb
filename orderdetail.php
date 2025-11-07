<?php 
include 'config/koneksi.php';

$OrderID = $_GET['OrderID'];

$query = "
    SELECT od.OrderID, p.ProductName, od.UnitPrice, od.Quantity, od.Discount,
        (od.UnitPrice * od.Quantity * (1 - od.Discount)) AS SubTotal 
    FROM orderdetails od
    JOIN products p ON od.ProductID = p.ProductID
    WHERE od.OrderID = '$OrderID'
";

$result = mysqli_query($koneksi, $query);

$grandTotal = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Order</title>
</head>
<body>
    <h2>Detail Order ID: <?php echo $OrderID; ?></h2>
    <a href="javascript:history.back()"> <- Kembali </a>
    <br><br>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Order ID</th>
            <th>Product Name</th>
            <th>Unit Price</th>
            <th>Quantity</th>
            <th>Discount</th>
            <th>Sub Total</th>
        </tr>
        <?php 
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['OrderID']}</td>";
            echo "<td>{$row['ProductName']}</td>";
            echo "<td>{$row['UnitPrice']}</td>";
            echo "<td>{$row['Quantity']}</td>";
            echo "<td>{$row['Discount']}</td>";
            echo "<td>" . number_format($row['SubTotal'], 2) . "</td>";
            echo "</tr>";
            
            $grandTotal += $row['SubTotal'];
        }
        ?>
        <tr>
            <td colspan="5" align="right"><b>Total:</b></td>
            <td><b><?php echo number_format($grandTotal, 2); ?></b></td>
        </tr>
    </table>
</body>
</html>
