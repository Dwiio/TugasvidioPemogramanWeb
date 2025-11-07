<?php 
include 'config/koneksi.php';

$CustomerID= $_GET['CustomerID'];

$customerQuery = "SELECT CompanyName FROM customers WHERE CustomerID = '$CustomerID'";
$customerResult = mysqli_query($koneksi, $customerQuery);

$orderQuery = "SELECT OrderID, OrderDate FROM orders WHERE CustomerID = '$CustomerID'";
$orderResult = mysqli_query($koneksi,$orderQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Order</title>
</head>
<body>
    <h2>Daftar Order dari Customer: <?php echo $customer['CompanyName']; ?></h2>
    <a href="customers.php"> <- Kembali ke Daftar Customer</a>
    <br><br>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Order ID</th>
            <th>Order Date</th>
            <th>Action</th>
        </tr>
        <?php 
        while ($order = mysqli_fetch_assoc($orderResult)) {
            echo "<tr>";
            echo "<td>{$order['OrderID']}</td>";
            echo "<td>{$order['OrderDate']}</td>";
            echo "<td><a href='orderdetail.php?OrderID={$order['OrderID']}'>Lihat Detail</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>