<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Collector Office</title>
<style>
  body {
    font-family: Arial, sans-serif;
    font-size: 16px;
    line-height: 1.5;
    margin: 0; padding: 0;
    background: #f8f8f8;
    color: #333;
    scroll-behavior: smooth;
  }
  header {
    background: #005ea5;
    padding: 15px 20px;
    position: sticky;
    top: 0;
    z-index: 10;
    text-align: center;
  }
  header nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
  }
  header nav a {
    color: white;
    text-decoration: none;
    margin: 0 10px;
    font-weight: bold;
    transition: color 0.3s ease;
  }
  header nav a:hover {
    color: #ffcc00;
  }
  #hero {
    background: url('collector.jpg') no-repeat center center/cover;
    color: black;
    padding: 80px 20px;
    text-align: center;
  }
  #hero h1 {
    font-size: 2.5rem;
    animation: fadeInDown 1s ease;
  }
  #hero p {
    font-size: 1.2rem;
    animation: fadeInUp 1.5s ease;
  }
  .cta-button {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 25px;
    background-color: #ffcc00;
    color: black;
    font-weight: bold;
    text-decoration: none;
    border-radius: 8px;
    transition: transform 0.3s ease, background-color 0.3s ease;
  }
  .cta-button:hover {
    background-color: #e6b800;
    transform: scale(1.05);
  }
  
  #news {
    padding: 30px 20px;
    background: #005ea5;
    color: white;
    overflow: hidden;
    white-space: nowrap;
    position: relative;
  }
  .news-ticker p {
    display: inline-block;
    padding-left: 100%;
    will-change: transform;
    white-space: nowrap;
    position: absolute;
    animation: ticker 18s linear infinite;
  }
  @keyframes ticker {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
  }
  #accessibility {
    padding: 40px 20px;
    background: #f4f4f4;
    text-align: center;
  }
  #accessibility button {
    margin: 10px;
    padding: 10px 15px;
    font-size: 16px;
    cursor: pointer;
    border-radius: 5px;
    border: 1px solid #005ea5;
    background: white;
    color: #005ea5;
    transition: all 0.3s ease;
  }
  #accessibility button:hover {
    background-color: #005ea5;
    color: white;
  }
  body.high-contrast {
    background: black;
    color: yellow;
  }
  body.high-contrast a, body.high-contrast button {
    background: yellow;
    color: black;
  }
  footer {
    background: #003d66;
    color: white;
    text-align: center;
    padding: 20px;
    margin-top: 40px;
  }
  @keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
  @media (max-width: 768px) {
    header nav {
      flex-direction: column;
    }
    .service-cards {
      flex-direction: column;
      align-items: center;
    }
    .service-card {
      width: 90%;
    }
  }
</style>
</head>
<body>

<header>
  <nav>
    <div class="logo"><strong><b>Collector Office</b></strong></div>
    <div class="links">
      <a href="#hero">Home</a>
      <a href="news.php">News</a>
      <a href="accessibility.php">Accessibility</a>
    </div>
  </nav>
</header>

<section id="hero">
  <div class="hero-content">
    <h1>Welcome to the Collector Office</h1>
    <p>Your trusted partner in public services and community engagement.</p>
    <a href="service.php" class="cta-button">Explore Our Services</a>
  </div>
</section>

<footer>
  <p>&copy; 2025 Collector Office. All rights reserved.</p>
</footer>
</body>
</html>
