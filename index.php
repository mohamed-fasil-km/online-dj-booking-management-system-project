<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DJ ROCKS || Home Page</title>
  <link href="css/bootstrap.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Monoton&family=Orbitron:wght@500;700&family=Poppins:wght@300;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
    :root {
      --neon-pink: #ff007f;
      --neon-cyan: #00ffe5;
      --neon-purple: #9d00ff;
      --dark-bg: #0a0a0a;
      --darker-bg: #050505;
    }
    
    body {
      background-color: var(--dark-bg);
      color: #fff;
      font-family: 'Orbitron', sans-serif;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    header, footer {
      background: linear-gradient(135deg, #111 0%, #000 100%);
      padding: 20px;
      text-align: center;
      box-shadow: 0 0 25px var(--neon-cyan);
      position: relative;
      z-index: 100;
    }

    header h1 {
      margin: 0;
      font-family: 'Monoton', cursive;
      color: var(--neon-pink);
      font-size: 3.5rem;
      letter-spacing: 3px;
      text-shadow: 0 0 10px var(--neon-pink), 0 0 20px var(--neon-pink);
      animation: flicker 3s infinite alternate;
    }

    footer p {
      margin: 0;
      font-family: 'Orbitron', sans-serif;
      color: #fff;
      font-size: 0.9rem;
    }

    .hero {
      position: relative;
      height: 100vh;
      width: 100%;
      overflow: hidden;
    }

    .swiper {
      width: 100%;
      height: 100%;
    }

    .swiper-slide {
      position: relative;
    }

    .swiper-slide img {
      width: 100%;
      height: 100vh;
      object-fit: cover;
      filter: brightness(0.4) contrast(1.1);
    }

    .caption {
      position: absolute;
      top: 50%;
      left: 10%;
      transform: translateY(-50%);
      background: rgba(0, 0, 0, 0.7);
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 0 30px var(--neon-cyan);
      max-width: 600px;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(0, 255, 229, 0.2);
    }

    .caption h1 {
      font-family: 'Monoton', cursive;
      font-size: 4.5rem;
      color: var(--neon-cyan);
      margin-bottom: 20px;
      animation: glow 2s infinite ease-in-out, slideInLeft 1s ease-out;
      line-height: 1.1;
    }

    .caption p {
      font-family: 'Poppins', sans-serif;
      font-size: 1.1rem;
      margin-bottom: 30px;
      color: #eee;
      text-shadow: 0 0 5px #000;
    }

    .caption a {
      display: inline-block;
      padding: 15px 30px;
      background: var(--neon-pink);
      color: #fff;
      text-decoration: none;
      border-radius: 50px;
      font-weight: bold;
      font-size: 1.1rem;
      box-shadow: 0 0 15px var(--neon-pink);
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      border: none;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .caption a:hover {
      background: var(--neon-cyan);
      box-shadow: 0 0 25px var(--neon-cyan);
      color: #000;
      transform: translateY(-3px);
    }

    .caption a::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: 0.5s;
    }

    .caption a:hover::before {
      left: 100%;
    }

    @keyframes glow {
      0% { text-shadow: 0 0 10px var(--neon-cyan); }
      50% { text-shadow: 0 0 30px var(--neon-cyan), 0 0 50px var(--neon-purple); }
      100% { text-shadow: 0 0 10px var(--neon-cyan); }
    }

    @keyframes flicker {
      0%, 19%, 21%, 23%, 25%, 54%, 56%, 100% {
        text-shadow: 0 0 10px var(--neon-pink), 0 0 20px var(--neon-pink);
      }
      20%, 24%, 55% {
        text-shadow: none;
      }
    }

    .swiper-pagination-bullet {
      width: 12px;
      height: 12px;
      background: var(--neon-purple);
      opacity: 0.7;
      transition: all 0.3s ease;
    }

    .swiper-pagination-bullet-active {
      background: var(--neon-pink);
      transform: scale(1.3);
      box-shadow: 0 0 10px var(--neon-pink);
    }

    /* Particle background effect */
    .particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: 1;
      pointer-events: none;
    }

    .particle {
      position: absolute;
      background: var(--neon-cyan);
      border-radius: 50%;
      opacity: 0.6;
      animation: float linear infinite;
    }

    @keyframes float {
      0% { transform: translateY(0) rotate(0deg); opacity: 0.6; }
      100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      header h1 {
        font-size: 2.5rem;
      }
      
      .caption {
        left: 5%;
        right: 5%;
        padding: 20px;
      }
      
      .caption h1 {
        font-size: 2.5rem;
      }
      
      .caption a {
        padding: 12px 25px;
        font-size: 1rem;
      }
    }
  </style>
</head>
<body>

<?php include_once('includes/header.php'); ?>

<div class="hero">
  <!-- Particle background -->
  <div class="particles" id="particles"></div>
  
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <img src="images/BG1.jpg" alt="DJ Performance">
        <div class="caption animate_animated animate_fadeIn">
          <h1>Welcome to DJ ROCKS</h1>
          <p>Premium DJ services for unforgettable events and parties</p>
          <a href="about.php">know about us</a>
        </div>
      </div>
      <div class="swiper-slide">
        <img src="images/BG2.jpg" alt="DJ Mixing">
        <div class="caption animate_animated animate_fadeIn">
          <h1>Feel the Beat</h1>
          <p>Experience the energy of our world-class DJs</p>
          <a href="services.php">oUr SeRvIcE</a>
        </div>
      </div>
      <div class="swiper-slide">
        <img src="images/10.jpg" alt="Concert Crowd">
        <div class="caption animate_animated animate_fadeIn">
          <h1>Live the Vibe</h1>
          <p>Check out our upcoming events and join the party</p>
          <a href="contact.php">GeT iN ToUcH</a>
        </div>
      </div>
      <div class="swiper-slide">
        <img src="images/5.jpg" alt="Party Scene">
        <div class="caption animate__animated animate__fadeIn">
          <h1>Party Hard</h1>
          <p>Get in touch to bring the ultimate party experience to your event</p>
          <a href="status.php">cHeCk YoUr StAtUs</a>
        </div>
      </div>
    </div>
    <div class="swiper-pagination"></div>
  </div>
</div>

<?php include_once('includes/footer.php'); ?>

<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
  // Initialize Swiper with fade effect
  var swiper = new Swiper(".mySwiper", {
    effect: "fade",
    fadeEffect: {
      crossFade: true
    },
    loop: true,
    autoplay: {
      delay: 5000,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    speed: 1000,
  });

  // Create particle effect
  document.addEventListener('DOMContentLoaded', function() {
    const particlesContainer = document.getElementById('particles');
    const particleCount = 30;
    
    for (let i = 0; i < particleCount; i++) {
      const particle = document.createElement('div');
      particle.classList.add('particle');
      
      // Random properties
      const size = Math.random() * 6 + 2;
      const posX = Math.random() * 100;
      const duration = Math.random() * 15 + 10;
      const delay = Math.random() * -20;
      
      particle.style.width = `${size}px`;
      particle.style.height = `${size}px`;
      particle.style.left = `${posX}%`;
      particle.style.animationDuration = `${duration}s`;
      particle.style.animationDelay = `${delay}s`;
      
      particlesContainer.appendChild(particle);
    }
  });
</script>

</body>
</html>