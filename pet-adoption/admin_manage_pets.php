<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM pets");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Pets</title>
<style>
body{font-family:Arial;padding:30px}
table{width:100%;border-collapse:collapse;background:white}
th,td{padding:10px;border:1px solid #ddd;text-align:center}
th{background:#ff6f61;color:white}
a{color:red;text-decoration:none}
</style>
</head>

<body>

<h2>Manage Pets 🛠️</h2>
<a href="admin_add_pet.php">➕ Add New Pet</a>
<br><br>

<table>
<tr>
<th>Image</th><th>Name</th><th>Breed</th><th>Age</th><th>Action</th>
</tr>

<?php while($p=mysqli_fetch_assoc($result)){ ?>
<tr>
<td><img src="images/<?= $p['image'] ?>" width="80"></td>
<td><?= $p['name'] ?></td>
<td><?= $p['breed'] ?></td>
<td><?= $p['age'] ?></td>
<td>
<a href="delete_pet.php?id=<?= $p['id'] ?>"
onclick="return confirm('Delete this pet?')">
Delete
</a>
</td>
</tr>
<?php } ?>

</table>

</body>
</html>
