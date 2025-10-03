<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kinte Chai | Computer Parts Store</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <style>
    body {
  margin: 0;
  font-family: 'Orbitron', sans-serif;
  color: #fff;
  background-size: 400% 400%;
  animation: darkGradientShift 20s ease infinite;
}

/* Dark gradient cycle */
@keyframes darkGradientShift {
  0% {
    background: linear-gradient(-45deg, #0f0c29, #302b63, #24243e, #0f0c29);
  }
  25% {
    background: linear-gradient(-45deg, #1a1a2e, #16213e, #0f3460, #1a1a2e);
  }
  50% {
    background: linear-gradient(-45deg, #0d0d0d, #1f1c2c, #2c2c54, #0d0d0d);
  }
  75% {
    background: linear-gradient(-45deg, #1b2735, #090a0f, #1b2735, #090a0f);
  }
  100% {
    background: linear-gradient(-45deg, #0f0c29, #302b63, #24243e, #0f0c29);
  }
}
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 50px;
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid #00ffe7;
    }

    .logo {
      font-size: 28px;
      font-weight: bold;
      color: #00ffe7;
      text-shadow: 0 0 10px #00ffe7;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #fff;
      transition: 0.3s;
    }

    nav a:hover {
      color: #00ffe7;
      text-shadow: 0 0 5px #00ffe7;
    }

    .hero {
      text-align: center;
      padding: 100px 20px;
    }

    .hero h1 {
      font-size: 60px;
      margin-bottom: 20px;
      color: #00ffe7;
      text-shadow: 0 0 20px #00ffe7;
    }

    .hero p {
      font-size: 20px;
      margin-bottom: 30px;
    }

    .btn {
      padding: 15px 30px;
      background: #00ffe7;
      color: #000;
      border: none;
      border-radius: 30px;
      font-weight: bold;
      text-decoration: none;
      box-shadow: 0 0 10px #00ffe7;
      transition: 0.3s;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { box-shadow: 0 0 10px #00ffe7; }
      50% { box-shadow: 0 0 20px #00ffe7; }
      100% { box-shadow: 0 0 10px #00ffe7; }
    }

    .btn:hover {
      background: #fff;
      color: #000;
    }

    .categories {
      text-align: center;
      padding: 60px 20px;
    }

    .categories h2 {
      font-size: 36px;
      margin-bottom: 10px;
      color: #00ffe7;
    }

    .categories h3 {
      font-size: 18px;
      margin-bottom: 40px;
      color: #ccc;
    }

    .card-grid {
  display: flex;
  justify-content: center;
  gap: 40px;        /* card এর মাঝে বেশি ফাঁকা */
  flex-wrap: wrap;
  max-width: 1200px;
  margin: 0 auto;   /* grid center হবে */
}

.card {
  position: relative;
  background: rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(12px);
  border-radius: 15px;
  padding: 30px;
  width: 180px;        /* box একটু বড় */
  font-size: 20px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 0 20px #00ffe7;
  transition: 0.3s;
  cursor: pointer;
  margin-bottom: 30px; /* নিচে extra ফাঁকা */
}

    .card::before {
      content: '';
      position: absolute;
      top: -10px; left: -10px;
      width: calc(100% + 20px);
      height: calc(100% + 20px);
      border: 2px solid #00ffe7;
      border-radius: 20px;
      animation: glowPulse 2s infinite;
    }

    @keyframes glowPulse {
      0% { box-shadow: 0 0 5px #00ffe7; }
      50% { box-shadow: 0 0 20px #00ffe7; }
      100% { box-shadow: 0 0 5px #00ffe7; }
    }

    .card:hover {
      transform: rotate(-1deg) scale(1.05);
      background: rgba(0,255,231,0.1);
      box-shadow: 0 0 30px #00ffe7;
    }

    footer {
      text-align: center;
      padding: 30px;
      background: rgba(255, 255, 255, 0.05);
      border-top: 1px solid #444;
      font-size: 14px;
    }

.banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 50px;
  gap: 40px;
  flex-wrap: wrap; /* ছোট স্ক্রিনে নিচে চলে যাবে */
}
.banner-left {
  flex: 0.7;
  display: flex;
  justify-content: flex-start;
  padding-left: 400px;  /* এখানে left side gap */
}


.banner-left img {
  max-width: 700px;
  width: 200%;
  border-radius: 15px;
  box-shadow: 0 0 20px #00ffe7;
}

.banner-right {
  flex: 1;
  color: #fff;
}

.banner-right h1 {
  font-size: 49px;
  color: #00ffe7;
  text-shadow: 0 0 10px #00ffe7;
  margin-bottom: 20px;
}

.banner-right p {
  font-size: 21px;
  margin-bottom: 30px;
  line-height: 1.6;
  color: #ddd;
}

.banner-right .btn {
  padding: 15px 30px;
  background: #00ffe7;
  color: #000;
  border-radius: 30px;
  text-decoration: none;
  font-weight: bold;
  transition: 0.3s;
  box-shadow: 0 0 15px #00ffe7;
}

.banner-right .btn:hover {
  background: #fff;
  color: #000;
}


  </style>
</head>
<body>
  <header>
    <div class="logo">KINTE CHAI .com</div>
    <nav>
      <a href="#">Home</a>
      <a href="#">Products</a>
      <a href="#">Categories</a>
      <a href="#">Login</a>
      <a href="#">Cart 🛒</a>
    </nav>
  </header>

<section class="banner">
  <div class="banner-left">
    <img src="mainposter.png" alt="Main Poster">
  </div>
  <div class="banner-right">
    <h1>Welcome to Kinte Chai</h1>
    <p> The best computer parts, gaming gear and accessories for your PC in one place.<br>
      We offer genuine products, at affordable prices, with fast delivery guaranteed.<br>
      আপনার পিসির জন্য সেরা কম্পিউটার যন্ত্রাংশ, গেমিং গিয়ার এবং আনুষাঙ্গিক এক জায়গায়।<br>
      দ্রুত ডেলিভারির নিশ্চয়তা সহ আমরা সাশ্রয়ী মূল্যে আসল পণ্য অফার করি।
    </p>
    <a href="#" class="btn">Explore Now</a>
  </div>
</section>


  <main>
    <section class="hero">
      <h1>Upgrade Your Rig</h1>
      <p>Premium computer parts. Digital vibes. Delivered.</p>
      <a href="#" class="btn">Browse Products</a>
    </section>

    <section class="categories">
      <h2>কি কিনতে চান ক্লিক করুন</h2>
      <h3>Click what you want to buy</h3>
      <div class="card-grid">
  <div class="card">SSD</div>
  <div class="card">RAM</div>
  <div class="card">GPU</div>
  <div class="card">Processor</div>
  <div class="card">Monitor</div>
  <div class="card">Keyboard</div>
  <div class="card">Mouse</div>
  <div class="card">Headphone</div>
  <div class="card">Sound Box</div>
  <div class="card">Motherboard</div>
  <div class="card">Casing</div>
  <div class="card">Cooler</div>
  <div class="card">Power Supply</div>
  <div class="card">Webcam</div>
  <div class="card">Microphone</div>
  <div class="card">UPS</div>
  <div class="card">Gaming Chair</div>
</div>

    </section>
  </main>

  <footer>
    <p>&copy; 2025 kintechai.com.bd | Powered by Tithi</p>
  </footer>
</body>
</html>
