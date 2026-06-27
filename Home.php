<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>iPrint</title>
<link rel="stylesheet" href="Home.css">
<?php include 'header.php'?>
</head>
<body>

    <main>
        <section class="hero">
            <h1>Welcome to iPrint</h1>
            <p>Your one-stop solution for all printing needs</p>
        </section>

        <section class="services">
            <a href="Document.php" class="service-card">
              <img src="DocumentIcon.png" alt="Documents">
              <span>Documents</span>
           </a>
            <a href="Tarpaulin.php" class="service-card">
              <img src="TarpaulinIcon.png" alt="Tarpaulin">
              <span>Tarpaulin</span>
           </a>
            <a href="Stickers.php" class="service-card">
              <img src="StickerIcon.jpg" alt="Stickers">
              <span>Stickers</span>
           </a>
           <a href="BusinessCards.php" class="service-card">
              <img src="BusinessCardIcon.jpg" alt="Business Cards">
              <span>Business Cards</span>
           </a>
        </section>
    <section class="about-section">
    <div class="about-card">
        <h2>About Us</h2>
        <p>
            iPrint is your trusted one-stop printing service. We provide high-quality printing for
            documents, tarpaulins, stickers, and business cards — fast, affordable, and reliable.
        </p>

        <h2>Our Location</h2>
        <p>
      <span class="location-pin">📍</span>
We are located at <strong>121 President Jose P. Laurel Highway</strong>.  
Visit us anytime or message us for quick orders.

<!-- GOOGLE MAP EMBED -->
<div class="map-container" style="margin-top:15px;">
    <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3864.649973999263!2d121.12804327513094!3d14.083245489246595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd7df67682df6f%3A0x9fe5fc0d9af8b2e4!2s121%20Pres.%20Jose%20P.%20Laurel%20Hwy!5e0!3m2!1sen!2sph!4v1734979988223!5m2!1sen!2sph"
        width="100%" 
        height="300" 
        style="border:0; border-radius:10px;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
        </p>
    </div>
</section>

    </main>
</body>
</html>
