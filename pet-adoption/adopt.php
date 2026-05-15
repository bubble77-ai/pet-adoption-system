<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/* Map pet names to images */
$petImages = [
    "Max" => "germandhepherd.webp",
    "Buddy" => "golddenretriver.webp",
    "Charlie" => "shih.jpg",
    "Milo" => "orientalshoethaircat.jpg",
    "Luna" => "russiancat.jpg",
    "Peaches" => "sphinxcat.jpg"
];

$petName = $_GET['pet'] ?? "";
$breed   = $_GET['breed'] ?? "";
$image   = $petImages[$petName] ?? "background.jpg";

/* FORM SUBMISSION */
if (isset($_POST['submit'])) {

    $pet_name = $_POST['pet_name'];
    $breed = $_POST['breed'];
    $name = $_POST['customer_name'];
    $phone = $_POST['customer_phone'];
    $email = $_POST['customer_email'];

    // Gmail validation
    if (!str_ends_with($email, '@gmail.com')) {
        $error = "Please use a valid Gmail address (@gmail.com)";
    } else {

        $sql = "INSERT INTO adoption_requests 
                (pet_name, breed, customer_name, customer_phone, customer_email)
                VALUES ('$pet_name','$breed','$name','$phone','$email')";

        if (mysqli_query($conn, $sql)) {
            $success = true;
        } else {
            $error = "Something went wrong. Try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Adopt a Pet</title>

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#ffecd2,#fcb69f);
}

.adopt-box{
    background:white;
    width:440px;
    padding:35px;
    border-radius:22px;
    box-shadow:0 30px 60px rgba(0,0,0,0.25);
    text-align:center;
    animation: pop 0.6s ease;
}

@keyframes pop{
    from{transform:scale(0.9);opacity:0;}
    to{transform:scale(1);opacity:1;}
}

.pet-photo{
    width:100%;
    height:220px;
    object-fit:cover;
    border-radius:16px;
    margin-bottom:15px;
}

.adopt-box h2{
    color:#ff6f61;
    margin-bottom:8px;
}

.adopt-box p{
    color:#666;
    font-size:14px;
}

.adopt-box input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:12px;
    border:1px solid #ddd;
    font-size:15px;
}

.adopt-box button{
    width:100%;
    padding:14px;
    margin-top:15px;
    background:#ff6f61;
    border:none;
    color:white;
    font-size:16px;
    border-radius:14px;
    cursor:pointer;
    transition:0.3s;
}

.adopt-box button:hover{
    background:#e85b50;
    transform: translateY(-2px);
}

.success{
    color:#28a745;
    font-size:16px;
    margin-top:20px;
}
</style>
</head>

<body>

<div class="adopt-box">

<?php if(isset($success)){ ?>

    <h2>🎉 Thank You for Adopting!</h2>
    <p>
        Your request has been received ❤️<br>
        Please wait for our call, we will contact you soon.
    </p>

    <p class="success">🐾 Redirecting you back to home...</p>

    <script>
        setTimeout(() => {
            window.location.href = "main.php";
        }, 3000);
    </script>

<?php } else { ?>

    <img src="images/<?php echo htmlspecialchars($image); ?>" class="pet-photo">

    <h2>🐾 Adopt <?php echo htmlspecialchars($petName); ?></h2>
    <p><?php echo htmlspecialchars($breed); ?></p>

    <form method="post">
        <input type="text" name="pet_name" value="<?php echo htmlspecialchars($petName); ?>" readonly>
        <input type="text" name="breed" value="<?php echo htmlspecialchars($breed); ?>" readonly>
        <input type="text" name="customer_name" placeholder="Your Name" required>

        <input 
            type="text"
            name="customer_phone"
            placeholder="Phone Number (10 digits)"
            maxlength="10"
            pattern="[0-9]{10}"
            title="Please enter exactly 10 digits"
            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
            required
        >

        <input type="email" name="customer_email" placeholder="Gmail Address" required>
        <button name="submit">Adopt with Love ❤️</button>
    </form>

<?php } ?>

</div>

<?php if(isset($error)){ ?>
<script>
alert("<?= $error ?>");
</script>
<?php } ?>

</body>
</html>
