<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | MobileMart</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    body {
      font-family: 'Segoe UI', Arial, sans-serif;
      background: #f9f9f9;
      margin: 0;
      padding: 0;
    }
    header {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 15px;
    }
    nav a {
      color: #fff;
      margin: 0 15px;
      text-decoration: none;
      font-weight: 500;
    }
    .about-section {
      max-width: 900px;
      margin: 50px auto;
      background: #fff;
      border-radius: 10px;
      padding: 40px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .about-section h2 {
      color: #007bff;
      text-align: center;
      margin-bottom: 20px;
    }
    .about-section p {
      font-size: 16px;
      line-height: 1.6;
      color: #555;
    }
    .team {
      margin-top: 40px;
    }
    .team h3 {
      text-align: center;
      margin-bottom: 15px;
    }
    .team-members {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 25px;
    }
    .member {
      background: #f2f2f2;
      padding: 20px;
      border-radius: 10px;
      width: 220px;
      text-align: center;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .member img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      margin-bottom: 10px;
    }
    footer {
      background: #f2f2f2;
      text-align: center;
      padding: 15px;
      margin-top: 50px;
    }
  </style>
</head>
<body>

<header>
  <h1>MobileMart</h1>
  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="about.php">About</a>
    
  </nav>
</header>

<div class="about-section">
  <h2>About MobileMart</h2>
  <p>
    Welcome to <strong>MobileMart</strong> — your trusted online destination for the latest smartphones and accessories.
    Founded in 2025, we aim to bring you the best mobile devices at affordable prices, paired with excellent customer service.
  </p>
  <p>
    At MobileMart, we believe that technology should make life easier, faster, and more connected.
    That’s why we’ve built a platform where you can explore, compare, and purchase top-brand phones like Apple, Samsung, OnePlus, and Xiaomi — all in one place.
  </p>

  <div class="team">
    <h3>Our Team</h3>
    <div class="team-members">
      <div class="member">
        <img src="assets/images/team1.png" alt="Team Member">
        <h4>Nilupul Peiris</h4>
        <p>Founder & Developer</p>
      </div> 
    </div>
  </div>
</div>

<footer>
  <p>&copy; 2025 MobileMart. All Rights Reserved.</p>
</footer>

</body>
</html>
