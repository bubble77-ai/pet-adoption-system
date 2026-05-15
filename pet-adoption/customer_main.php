<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role']!='customer'){
    header("Location: login.php");
}
?>
<!-- CONTACT & LOCATION -->
<div class="info-section">
    <h2>Contact Us</h2>
    <p>Get in touch with us for adoption inquiries</p>

    <div class="info-box">
        <div class="contact-card">
            <h3>📞 Contact Details</h3>
            <p><strong>Phone:</strong> +977-9800000000</p>
            <p><strong>Email:</strong> petadoption@gmail.com</p>
            <p><strong>Working Hours:</strong> 9 AM – 5 PM</p>
        </div>

        <div class="contact-card">
            <h3>📍 Our Location</h3>
            <p>Pet Adoption Center</p>
            <p>Kathmandu, Nepal</p>
            <p>Near Main Road</p>
        </div>
    </div>

    <div class="map-box">
        <h3>Find Us on Map</h3>
        <iframe 
            src="https://www.google.com/maps?q=Kathmandu,Nepal&output=embed"
            width="80%" 
            height="300" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</div>
<style>
    /* Contact & Location */
.info-section{
    background:white;
    padding:50px 40px;
    margin-top:40px;
}

.info-section h2{
    text-align:center;
    margin-bottom:10px;
}

.info-section p{
    text-align:center;
    color:#666;
    margin-bottom:30px;
}

.info-box{
    display:flex;
    justify-content:space-around;
    flex-wrap:wrap;
    gap:30px;
}

.contact-card{
    background:#f9f9f9;
    padding:25px;
    width:300px;
    border-radius:8px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.contact-card h3{
    margin-top:0;
}

.map-box{
    width:100%;
    margin-top:30px;
    text-align:center;
}
</style>