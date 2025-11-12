<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Recipe Sharing | FAQs</title>
  <style>
    /* Global Reset */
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
      color: white;
      font-size: 22px;
      font-weight: bold;
      letter-spacing: 1px;
    }
.logo img {
      height: 70px;   /* Adjust logo height here */
      width: auto;    /* Keeps proportions */
      display: block; /* Avoids spacing issues */
      cursor: pointer;
    }
    nav a {
      color: white;
      text-decoration: none;
      margin-left: 25px;
      font-weight: bold;
      transition: color 0.3s;
    }

    nav a:hover {
      color: #ffeaa7;
    }

    /* 🌙 Dark Mode Button */
    .dark-toggle {
      background: transparent;
      border: 2px solid white;
      color: white;
      border-radius: 20px;
      padding: 5px 10px;
      font-size: 14px;
      cursor: pointer;
      margin-left: 15px;
      transition: background 0.3s, color 0.3s;
    }
    .dark-toggle:hover {
      background: white;
      color: #e67e22;
    }

    /* Hero Section */
    .hero {
      background: url('https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80') center/cover no-repeat;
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

    .hero h1 {
      position: relative;
      z-index: 1;
      font-size: 48px;
      margin-bottom: 10px;
    }

    .hero p {
      position: relative;
      z-index: 1;
      font-size: 20px;
    }

    /* Main Container */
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

    h2, h3 {
      color: #e67e22;
      margin-bottom: 10px;
    }

    p {
      margin-bottom: 20px;
      font-size: 17px;
    }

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

    .back-btn:hover {
      background: #cf6d17;
    }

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

    /* 🌙 Dark Mode Theme */
    body.dark { background: #1e1e1e; color: #f1f1f1; }
    body.dark nav { background: linear-gradient(90deg, #3b3b3b, #555); }
    body.dark .container { background: #2c2c2c; color: #f1f1f1; }
    body.dark footer { background: #333; color: #f1f1f1; }
    body.dark .back-btn { background: #555; }
    body.dark h2, body.dark h3 { color: #f39c12; }

    /* Animation */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav>
    <div class="logo">
    <a href="index.php">
   <img src="logo.jpg" alt="Restaurant Logo" class="logo">

  </div>
    <div>
      <a href="index.php">Home</a>
      <a href="faqs.php">FAQs</a>
      <a href="about.php">About Us</a>
      <a href="add_recipe.php">Add Recipe</a>
      <button id="darkModeToggle" class="dark-toggle">🌙 Dark Mode</button>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Frequently Asked Questions</h1>
    <p>Find answers to common questions about Recipe Sharing</p>
  </section>

  <!-- Main Content -->
  <div class="container">
    <h2>❓ Your Questions Answered</h2>

    <h3>1. How do I submit a recipe?</h3>
    <p>Click on the <b>“Add Recipe”</b> link in the navigation bar and fill out the form with your recipe details, including ingredients, instructions, and an optional image or video link.</p>

    <h3>2. Can I edit or delete a recipe after posting?</h3>
    <p>Yes! Each recipe card on your homepage includes “Edit” and “Delete” buttons that allow you to make changes or remove a recipe at any time.</p>

    <h3>3. Do I need an account to comment?</h3>
    <p>No account is required — just enter your name and comment to share your thoughts. Our platform is open to all food lovers!</p>

    <h3>4. Is this site free to use?</h3>
    <p>Absolutely! <b>Recipe Sharing</b> is a free community platform where anyone can browse, post, and enjoy recipes.</p>

    <h3>5. What technologies were used to build this website?</h3>
    <p>This site was developed using <b>PHP</b>, <b>MySQL</b>, <b>HTML</b>, <b>CSS</b>, and <b>JavaScript</b> — designed to demonstrate full-stack development for a student project.</p>

    <!-- Back Button -->
    <a href="index.php" class="back-btn">⬅ Back to Home</a>
  </div>

  <!-- Footer -->
  <footer>
    &copy; <?php echo date("Y"); ?> Recipe Sharing | Built with ❤️ by Students
  </footer>

  <!-- 🌙 Dark Mode Script -->
  <script>
  const toggle = document.getElementById("darkModeToggle");
  const body = document.body;

  // Load dark mode preference
  if (localStorage.getItem("darkMode") === "true") {
    body.classList.add("dark");
    toggle.textContent = "☀️ Light Mode";
  }

  // Toggle dark mode
  toggle.addEventListener("click", () => {
    body.classList.toggle("dark");
    const isDark = body.classList.contains("dark");
    toggle.textContent = isDark ? "☀️ Light Mode" : "🌙 Dark Mode";
    localStorage.setItem("darkMode", isDark);
  });
  </script>

</body>
</html>
