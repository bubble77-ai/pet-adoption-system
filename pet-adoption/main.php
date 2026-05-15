<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Adopt a Pet</title>

<style>
body{
    margin:0;
    font-family: Arial, sans-serif;
    background:#f7f7f7;
    color:#333;
}

/* NAVBAR */
.navbar{
    position:sticky;
    top:0;
    z-index:1000;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:20px 50px;
    background:white;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.nav-left{
    display:flex;
    align-items:center;
    gap:25px;
}

.contact-top span{
    font-weight:600;
    padding:6px 12px;
    border-radius:6px;
    background:#f2f2f2;
    margin-right:8px;
    transition:all 0.3s ease;
}

.contact-top span:hover{
    background:#ff6f61;
    color:white;
}

.logout{
    text-decoration:none;
    padding:8px 18px;
    background:#444;
    color:white;
    border-radius:5px;
}

.logout:hover{
    background:#ff6f61;
}

/* HERO */
.hero{
    position:relative;
    background-image:url("images/background.jpg");
    background-size:cover;
    background-position:center;
    padding:140px 20px;
    text-align:center;
    color:white;
}

.hero::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.45);
}

.hero h1,.hero p{
    position:relative;
    z-index:1;
}

/* SECTION */
.section{
    padding:60px 80px;
    background:white;
}

/* PET CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:30px;
}

.card{
    position:relative;
    background:#fff;
    border-radius:6px;
    overflow:hidden;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    transition:transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 15px 35px rgba(0,0,0,0.25);
}

.badge{
    position:absolute;
    top:15px;
    left:15px;
    background:#ff6f61;
    color:white;
    padding:5px 10px;
    font-size:12px;
    border-radius:20px;
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    transition:transform 0.4s ease;
}

.card:hover img{
    transform:scale(1.08);
}

.card-body{
    padding:20px;
}

.card-body button{
    width:100%;
    padding:12px;
    background:#ff6f61;
    border:none;
    color:white;
    border-radius:6px;
    cursor:pointer;
}

.card-body button:hover{
    background:#e85b50;
    transform:scale(1.03);
}

/* TESTIMONIALS */
.testimonial-section{
    padding:60px 80px;
    background:#f9f9f9;
}

.testimonial{
    background:white;
    padding:25px;
    border-radius:8px;
    box-shadow:0 6px 15px rgba(0,0,0,0.1);
    margin-bottom:25px;
    transition:0.3s;
}

.testimonial:hover{
    transform:translateY(-6px);
    box-shadow:0 15px 30px rgba(0,0,0,0.25);
}

.stars{
    color:gold;
    font-size:18px;
}

/* FOOTER */
footer{
    background:#222;
    color:#ccc;
    text-align:center;
    padding:25px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <h2>Pet Adoption Center 🐶</h2>
        <div class="contact-top">
            <span>📞 9761894322</span>
            <span>📍 Narayanghat, Bharatpur</span>
        </div>
    </div>
    <a href="logout.php" class="logout">Logout</a>
</div>

<!-- HERO -->
<div class="hero">
    <h1>Adopt a Friend</h1>
    <p>These animals are looking for loving homes ❤️</p>
</div>

<!-- PETS FROM DATABASE ONLY -->
<div class="section">
<h2>Animals Available for Adoption</h2>

<div class="cards">

<?php
$result = mysqli_query($conn, "SELECT * FROM pets ORDER BY id DESC");

while($p = mysqli_fetch_assoc($result)){
?>
<div class="card">
    <span class="badge">Available</span>
    <img src="images/<?= htmlspecialchars($p['image']) ?>">
    <div class="card-body">
        <h3><?= htmlspecialchars($p['name']) ?></h3>
        <p><?= htmlspecialchars($p['breed']) ?></p>
        <a href="adopt.php?pet=<?= urlencode($p['name']) ?>&breed=<?= urlencode($p['breed']) ?>">
            <button>Adopt</button>
        </a>
    </div>
</div>
<?php } ?>

</div>
</div>

<!-- TESTIMONIALS -->
<div class="testimonial-section">
<h2>What Our Adopters Say</h2>

<div class="testimonial">
<div class="stars">⭐⭐⭐⭐</div>
<p>Adopting Max was the best decision of our life.</p>
<strong>— Anjali Manandhar</strong>
</div>

<div class="testimonial">
<div class="stars">⭐⭐⭐⭐</div>
<p>Very friendly staff and smooth adoption process.</p>
<strong>— Sijan Subedi</strong>
</div>

<div class="testimonial">
<div class="stars">⭐⭐⭐⭐</div>
<p>I highly recommend this adoption center.</p>
<strong>— Diya Poudel</strong>
</div>

</div>

<footer>
© 2026 Pet Adoption Center | Narayanghat, Bharatpur
</footer>

</body>
</html>
