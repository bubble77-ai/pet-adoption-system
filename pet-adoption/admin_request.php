<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
}

include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM adoption_requests");
?>

<!DOCTYPE html>
<html>
<head>
<title>Adoption Requests</title>
<style>
body{font-family:Arial; background:#f4f6f8;}
table{
    width:90%;
    margin:40px auto;
    border-collapse:collapse;
    background:white;
}
th, td{
    padding:12px;
    border:1px solid #ddd;
}
th{
    background:#333;
    color:white;
}
</style>
</head>
<body>

<h2 style="text-align:center;">Adoption Requests</h2>

<table>
<tr>
    <th>Pet</th>
    <th>Breed</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Email</th>
    <th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?php echo $row['pet_name']; ?></td>
    <td><?php echo $row['breed']; ?></td>
    <td><?php echo $row['customer_name']; ?></td>
    <td><?php echo $row['customer_phone']; ?></td>
    <td><?php echo $row['customer_email']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
 