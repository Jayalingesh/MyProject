<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Game Center</title>
  <link rel="stylesheet" href="Index1.css">
</head>
<body>

  <div class="sidebar" id="sidebar">
    <h2 class="sidebar-title">Game Center</h2>
    <a href="#home-section"><span class="icon">🏠</span><span class="text">Home</span></a>

    <a href="#game-section"><span class="icon">🎮</span><span class="text">Games</span></a>

    <a href="#about-section"><span class="icon">ℹ️</span><span class="text">About Us</span></a>

    <a href="#contact-section"><span class="icon">📞</span><span class="text">Contact</span></a>
  </div>

  <button class="toggle-btn" id="toggleBtn">☰</button>

  <div class="main-content">
    <header class="header">
      <h1>Welcome to Game Center</h1>
      <form action="login.php" method="post">
        <button type="submit">Login</button>
      </form>
    </header>
    <div class="main-container">
      <section class="home" id="home-section">
        <h2>Welcome to the Ultimate Online Gaming Experience!</h2>
        <P>
          Step into the digital battlefield where skills matter and fun never ends. Play free online games — no downloads, no limits, just pure excitement.
        </P>
      </section>

      <section class="Games" id="game-section">
        <h1>Games:</h1>
        <div class="Games-container">
          <div class="rock">
            <img src="image/Rock-logo.png" alt="Floppy Bird">
            <h3>Rock Paper Scissor</h3>
            <a href="Rock Paper Scissor.html"><button>Play</button></a>
          </div>
          <div class="floppy">
            <img src="image/Floppy Bird.png">
            <h3>Floppy Bird</h3>
            <a href="Floppy Bird.html"><button>Play</button></a>
          </div>
          <div class="haungman"></div>
        </div>
      </section>

      <section class="About" id="about-section">
        <h1>About Us:</h1>
        <div>
          <p>
            Welcome to Game Center — your ultimate destination for online gaming fun, thrill, and competition!<br> At Game Center, we believe gaming is more than just entertainment — it’s an experience, a passion, and a community. Whether you’re here to test your reflexes, challenge friends, or simply enjoy some classic fun, we’ve got everything you need in one place.
          </p>
        </div>
        <h1>We Offer:</h1>
        <div>
          <ul>
            <li>Wide Range of Games: From arcade classics to modern multiplayer hits, you’ll find something for every mood.</li>
            <li>Instant Play: No downloads, no delays — just click and play!</li>
            <li>Competitive Challenges: Take part in leaderboards, tournaments, and daily challenges to prove your skills.</li>
            <li>Secure & Fast Platform: We ensure smooth gameplay, fast loading times, and data security at every level.</li>
          </ul>
        </div>
      </section>

      <section class="contact-details" id="contact-section">
        <div class="contact-us">
          <h2>Get in Touch</h2>
          <p><strong>Email:</strong> <span class="mail">support@gamecenter.com</span></p>
          <p><strong>Phone:</strong> +91 98765 43210</p>
          <p><strong>Address:</strong> Game Center Pvt. Ltd., Chennai, India</p>
        </div>

        <div class="contact-form">
          <h3>Send Us a Message</h3>
          <form>
            <label for="name">Full Name:</label><br>
            <input type="text" id="name" name="name" placeholder="Enter your name" required><br><br>

            <label for="email">Email Address:</label><br>
            <input type="email" id="email" name="email" placeholder="Enter your email" required><br><br>

            <label for="message">Message:</label><br>
            <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea><br><br>

            <button type="submit">Send Message</button>
          </form>
        </div>
      </section>
    <footer>
      &copy; 2025 Game Centre. All rights reserved!
    </footer>

  </div>


  <script>
    // Sidebar toggle script
    document.getElementById("toggleBtn").addEventListener("click", function() {
      document.getElementById("sidebar").classList.toggle("collapsed");
    });


    document.addEventListener("DOMContentLoaded", () => {
      const sections = document.querySelectorAll("section[id]");
      const navLinks = document.querySelectorAll(".sidebar a");

      // Helper to clear and set active link
    function setActiveById(id) {
      navLinks.forEach(link => {
        link.classList.toggle("active", link.getAttribute("href") === "#" + id);
      });
    }

    // If page loads with a hash, mark the correct link
    if (window.location.hash) {
      const id = window.location.hash.substring(1);
      setActiveById(id);
    }

    // When user clicks a nav link, set it active immediately (helps single-frame jumps)
    navLinks.forEach(link => {
      link.addEventListener("click", (e) => {
        // optional: prevent default if you want smooth scroll handled by JS
        // e.preventDefault();
        const href = link.getAttribute("href");
        if (href && href.startsWith("#")) {
          const id = href.substring(1);
          // small timeout allows browser to update hash / scroll
          setTimeout(() => setActiveById(id), 10);
        }
      });
    });

    // IntersectionObserver options: adjust threshold to taste (0.5 = 50% visible)
    const observerOptions = {
      root: null,
      rootMargin: "0px 0px -30% 0px", // triggers a bit earlier when section is near top
      threshold: 0.25 // fire when 25% of the section is visible
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          setActiveById(entry.target.id);
        }
      });
    }, observerOptions);

    sections.forEach(sec => observer.observe(sec));
  });


  </script>
</body>
</html>
