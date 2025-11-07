<?php 
include 'config/koneksi.php';

$query = "SELECT CustomerID, CompanyName FROM customers";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die ("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Customer</title>
</head>
<body>
    <h2>Daftar Customer</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Customer ID</th>
            <th>Company Name</th>
            <th>Action</th>
        </tr>
        <?php 
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$row['CustomerID']}</td>";
            echo "<td>{$row['CompanyName']}</td>";

            echo "<td><a href='orderlist.php?CustomerID={$row['CustomerID']}'>Lihat Order</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>