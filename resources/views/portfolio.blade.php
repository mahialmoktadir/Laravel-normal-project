<x-navbar>
<x-slot name="title">
        Portfolio Page
    </x-slot>
    <x-slot name="hero">
        <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Me - Cosmic Portfolio</title>
  <style>
    /* Reset */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Poppins', sans-serif;
      background: radial-gradient(ellipse at center, #0b0c1e 0%, #000 100%);
      color: #fff;
      overflow-x: hidden;
    }

    /* Stars background */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: url('https://raw.githubusercontent.com/mahi-port/starfield/main/stars.png') repeat;
      z-index: -1;
      animation: starMove 100s linear infinite;
    }

    @keyframes starMove {
      0% { transform: translateY(0); }
      100% { transform: translateY(-1000px); }
    }

    header {
      text-align: center;
      padding: 100px 20px 50px;
      position: relative;
      z-index: 1;
    }

    header h1 {
      font-size: 4rem;
      color: #00ffff;
      text-shadow: 0 0 10px #00ffff, 0 0 30px #ff00ff;
      animation: neonGlow 2s ease-in-out infinite alternate;
    }

    header p {
      font-size: 1.2rem;
      color: #ccc;
      max-width: 700px;
      margin: 20px auto 0;
      line-height: 1.6;
      text-align: center;
    }

    @keyframes neonGlow {
      0% { text-shadow: 0 0 10px #00ffff, 0 0 20px #ff00ff; }
      100% { text-shadow: 0 0 30px #00ffff, 0 0 60px #ff00ff, 0 0 100px #fff; }
    }

    section.about {
      display: flex;
      justify-content: center;
      align-items: center;
      flex-wrap: wrap;
      padding: 50px 20px;
      gap: 50px;
      max-width: 1200px;
      margin: 0 auto;
      position: relative;
      z-index: 1;
    }

    .about-image {
      flex: 1;
      min-width: 300px;
      text-align: center;
      animation: float 6s ease-in-out infinite;
    }

    .about-image img {
      width: 80%;
      border-radius: 20px;
      box-shadow: 0 0 40px #00ffff88, 0 0 80px #ff00ff88;
      transition: transform 0.5s;
    }

    .about-image img:hover {
      transform: scale(1.05) rotate(2deg);
    }

    @keyframes float {
      0%,100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }

    .about-content {
      flex: 1.5;
      min-width: 300px;
      position: relative;
      animation: fadeIn 2s ease forwards;
      opacity: 0;
    }

    @keyframes fadeIn {
      0% { opacity: 0; transform: translateX(-50px); }
      100% { opacity: 1; transform: translateX(0); }
    }

    .about-content h2 {
      font-size: 2.8rem;
      color: #ff00ff;
      margin-bottom: 20px;
      text-shadow: 0 0 10px #ff00ff, 0 0 30px #00ffff;
    }

    .about-content p {
      font-size: 1.1rem;
      color: #ccc;
      margin-bottom: 25px;
      line-height: 1.6;
    }

    .skills {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 30px;
    }

    .skill-card {
      background: rgba(255,255,255,0.05);
      border: 1px solid #00ffff44;
      border-radius: 15px;
      padding: 20px;
      flex: 1;
      min-width: 150px;
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
    }

    .skill-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 30px #00ffff, 0 0 50px #ff00ff;
    }

    .skill-card h3 {
      margin-bottom: 10px;
      color: #00ffff;
      text-shadow: 0 0 10px #00ffff;
    }

    .skill-card p {
      font-size: 0.95rem;
      color: #ccc;
    }

    .btn-download {
      display: inline-block;
      margin-top: 20px;
      padding: 12px 30px;
      background: linear-gradient(45deg, #ff00ff, #00ffff);
      color: white;
      border-radius: 50px;
      text-decoration: none;
      font-size: 1rem;
      transition: all 0.4s;
      box-shadow: 0 0 20px #ff00ff88, 0 0 40px #00ffff88;
    }

    .btn-download:hover {
      transform: scale(1.1);
      box-shadow: 0 0 50px #ff00ff, 0 0 80px #00ffff;
    }

    /* Floating stars or particles */
    .star {
      position: absolute;
      width: 3px;
      height: 3px;
      background: white;
      border-radius: 50%;
      opacity: 0.8;
      animation: twinkle 3s infinite;
    }

    @keyframes twinkle {
      0%, 100% { opacity: 0.2; transform: scale(1); }
      50% { opacity: 1; transform: scale(1.5); }
    }

    @media(max-width: 900px){
      section.about { flex-direction: column-reverse; text-align: center; }
      .about-content h2 { font-size: 2.2rem; }
    }
  </style>
</head>
<body>

  <header>
    <h1>🌌 Welcome to My Universe</h1>
    <p>I am MaHi, a passionate web developer and designer. My mission is to craft cosmic, interactive, and visually stunning web experiences that leave a lasting impression. Explore my skills, achievements, and projects below!</p>
  </header>

  <section class="about">
    <div class="about-content">
      <h2>About Me</h2>
      <p>Hello! I'm MaHi, a creative web developer who loves turning ideas into digital reality. I specialize in modern, responsive web design, interactive UI, and visually immersive experiences. My work combines aesthetics with performance, ensuring users enjoy every interaction.</p>
      <p>With experience in HTML, CSS, JavaScript, React, and Tailwind, I deliver high-quality, engaging websites. I enjoy experimenting with animations, cosmic themes, and unique layouts to make every project stand out.</p>

      <div class="skills">
        <div class="skill-card">
          <h3>💻 Web Development</h3>
          <p>HTML, CSS, JS, React, Tailwind</p>
        </div>
        <div class="skill-card">
          <h3>🎨 Design</h3>
          <p>Modern UI/UX, interactive layouts, cosmic themes</p>
        </div>
        <div class="skill-card">
          <h3>🚀 Creativity</h3>
          <p>Animations, unique ideas, visually immersive experiences</p>
        </div>
      </div>

      <a href="#" class="btn-download">Download Resume</a>
    </div>

    <div class="about-image">
      <img src="https://images.unsplash.com/photo-1605902711622-cfb43c4437b0?crop=entropy&cs=tinysrgb&fit=max&w=500&h=500" alt="About Me">
    </div>
  </section>

</body>
</html>

    </x-slot>
</x-navbar>
