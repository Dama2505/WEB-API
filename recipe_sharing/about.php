<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | About Us</title>
  <style>
    /* Global Styles */
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: #fffaf3;
      color: #333;
      line-height: 1.6;
      transition: background 0.3s, color 0.3s;
    }

    /* Navigation Bar */
    nav {
      background: linear-gradient(90deg, #e67e22, #f39c12);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    nav .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    nav .logo img {
      height: 70px;
      width: auto;
      display: block;
      cursor: pointer;
    }
    nav .logo span {
      color: white;
      font-size: 22px;
      font-weight: bold;
      letter-spacing: 1px;
    }
    nav .nav-links {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    nav .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.3s;
    }
    nav .nav-links a:hover {
      color: #ffeaa7;
    }

    /* Dark Mode Button */
    .dark-toggle {
      background: transparent;
      border: 2px solid white;
      color: white;
      border-radius: 20px;
      padding: 5px 10px;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.3s, color 0.3s;
    }
    .dark-toggle:hover {
      background: white;
      color: #e67e22;
    }

    /* Hero Section */
    .hero {
      background: url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 100px 20px;
      position: relative;
    }
    .hero::after {
      content: '';
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.4);
    }
    .hero h1, .hero p {
      position: relative;
      z-index: 1;
    }
    .hero h1 { font-size: 50px; margin-bottom: 10px; }
    .hero p { font-size: 20px; }

    /* Content Section */
    .container {
      max-width: 900px;
      margin: 60px auto;
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      animation: fadeIn 1s ease-in-out;
      transition: background 0.3s, color 0.3s;
    }

    h2 { color: #e67e22; margin-bottom: 15px; }
    p { margin-bottom: 20px; font-size: 17px; }

    /* Members Section */
    .members-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }
    .member-card {
      text-align: center;
      background: #fff5e6;
      border-radius: 10px;
      padding: 15px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .member-card img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
      margin-bottom: 10px;
    }
    .member-card:hover {
      transform: translateY(-5px);
    }

    /* Contact Section */
    .contact-box {
      background: #fff5e6;
      border-left: 5px solid #e67e22;
      padding: 20px;
      border-radius: 8px;
      margin-top: 30px;
    }
    .contact-box p { margin: 5px 0; font-size: 16px; }

    /* Back Button */
    .back-btn {
      display: inline-block;
      background: #e67e22;
      color: white;
      text-decoration: none;
      padding: 10px 18px;
      border-radius: 6px;
      margin-top: 30px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .back-btn:hover { background: #cf6d17; }

    /* Footer */
    footer {
      text-align: center;
      background: #e67e22;
      color: white;
      padding: 15px;
      font-size: 14px;
      margin-top: 60px;
      transition: background 0.3s;
    }

    /* Dark Mode Theme */
    body.dark { background: #1e1e1e; color: #f1f1f1; }
    body.dark nav { background: linear-gradient(90deg, #3b3b3b, #555); }
    body.dark .container { background: #2c2c2c; color: #f1f1f1; }
    body.dark footer { background: #333; color: #f1f1f1; }
    body.dark .contact-box { background: #333; border-left-color: #f39c12; }
    body.dark h2 { color: #f39c12; }
    body.dark .back-btn { background: #555; }
    body.dark .member-card { background: #333; color: #f1f1f1; }

    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive */
    @media (max-width: 768px) {
      nav { flex-direction: column; gap: 15px; }
      .hero h1 { font-size: 36px; }
      .hero p { font-size: 16px; }
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav>
    <div class="logo">
      <a href="index.php"><img src="logo.jpg" alt="Recipe Sharing Logo"></a>
      
    </div>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="faqs.php">FAQs</a>
      <a href="about.php">About Us</a>
      <a href="add_recipe.php">Add Recipe</a>
      <button id="darkModeToggle" class="dark-toggle">🌙 Dark Mode</button>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>About Recipe Sharing</h1>
    <p>Discover, create, and share the joy of cooking together.</p>
  </section>

  <!-- About Content -->
  <div class="container">
    <h2>👩‍🍳 Who We Are</h2>
    <p>Welcome to <b>Recipe Sharing</b>, a warm and welcoming community where food lovers come together to share and discover delicious recipes from around the world.</p>
    <p>Our platform is built with passion for both food and technology. Whether you’re a beginner experimenting in the kitchen or a professional chef, this is your space to explore, learn, and inspire others with your culinary creations.</p>

    <h2>💡 Our Purpose</h2>
    <p>Our goal with <b>Recipe Sharing</b> is to create a vibrant online community where anyone with a passion for cooking can connect, learn, and inspire. Built by students using <b>PHP</b>, <b>MySQL</b>, and <b>XAMPP</b>, this platform demonstrates how database-driven web applications enable collaboration, creativity, and sharing of ideas.</p> 
    <p>We aim to make culinary experiences more interactive and accessible, helping users discover new recipes, document their own creations, and grow their skills while fostering a sense of community.</p>

    <!-- Members Section -->
    <h2>👥 Our Members</h2>
    <div class="members-grid">
      <div class="member-card">
        <img src="member1.jpg" alt="Member 1">
        <p><b>NUR QISTINA DAMIA BINTI ROSFAIZI</b></p>
      </div>
      <div class="member-card">
        <img src="member2.jpg" alt="Member 2">
        <p><b>NAURAH SYAMIMI BINTI SAZALI </b></p>
      </div>
      <div class="member-card">
        <img src="member3.jpg" alt="Member 3">
        <p><b>HAZIQAH HUMAIRA BINTI SO’AINI</b></p>
      </div>
      
    </div>

    <!-- Contact Section -->
    <div class="contact-box">
      <h2>📩 Contact Us</h2>
      <p><b>Email:</b> recipesharing@yahoo.com</p>
      <p><b>Phone:</b> 06-6352489</p>
    </div>

    <a href="index.php" class="back-btn">⬅ Back to Home</a>
  </div>

  <!-- Footer -->
  <footer>
    &copy; <?php echo date("Y"); ?> Recipe Sharing | Designed with ❤️ by Students
  </footer>

  <!-- Dark Mode Script -->
  <script>
    const toggle = document.getElementById("darkModeToggle");
    const body = document.body;

    if (localStorage.getItem("darkMode") === "true") {
      body.classList.add("dark");
      toggle.textContent = "☀️ Light Mode";
    }

    toggle.addEventListener("click", () => {
      body.classList.toggle("dark");
      const isDark = body.classList.contains("dark");
      toggle.textContent = isDark ? "☀️ Light Mode" : "🌙 Dark Mode";
      localStorage.setItem("darkMode", isDark);
    });
  </script>

</body>
</html>
