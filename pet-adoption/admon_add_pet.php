<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_pet'])) {
    $name = $_POST['name'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "images/".$image);

    mysqli_query($conn,
        "INSERT INTO pets (name, breed, age, image)
         VALUES ('$name','$breed','$age','$image')"
    );

    $success = "Pet added successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Pet</title>
<style>
body{font-family:Arial;background:#f4f6f8}
.box{width:400px;margin:80px auto;background:white;padding:30px;border-radius:10px}
input,button{width:100%;padding:10px;margin-top:10px}
button{background:#ff6f61;color:white;border:none}
</style>
</head>

<body>
<div class="box">
<h2>Add New Pet 🐾</h2>

<?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Pet Name" required>
    <input type="text" name="breed" placeholder="Breed" required>
    <input type="text" name="age" placeholder="Age" required>
    <input type="file" name="image" required>
    <button name="add_pet">Add Pet</button>
</form>
</div>
</body>
</html>
