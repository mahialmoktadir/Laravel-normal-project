<x-navbar>
<x-slot name="title">
        Services Page
    </x-slot>
    <x-slot name="hero">
        <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Services Section</title>
<style>
  body {
    margin: 0;
    padding-top: 6%;
    font-family: 'Poppins', sans-serif;
    background-color: #0d0d0d;
    color: #fff;
  }

  section.services {
    padding: 80px 20px;
    max-width: 1300px;
    margin: 0 auto;
    text-align: center;
    position: relative;
  }

  section.services h2 {
    font-size: 3rem;
    color: #00ffff;
    margin-bottom: 20px;
    text-shadow: 0 0 10px #00ffff, 0 0 30px #ff00ff;
  }

  section.services p {
    color: #aaa;
    font-size: 1.2rem;
    max-width: 700px;
    margin: 0 auto 50px auto;
    line-height: 1.6;
  }

  .services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 30px;
  }

  .service-card {
    background: #111;
    border-radius: 20px;
    padding: 30px 20px;
    position: relative;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.4s, box-shadow 0.4s;
    border: 1px solid #00ffff33;
  }

  .service-card:hover {
    transform: translateY(-10px) scale(1.05);
    box-shadow: 0 0 30px #00ffff, 0 0 50px #ff00ff;
  }

  .service-card::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(60deg, #ff00ff, #00ffff, #ff00ff);
    transform: rotate(45deg);
    transition: all 0.5s;
    opacity: 0.2;
  }

  .service-card:hover::before {
    opacity: 0.4;
  }

  .service-icon {
    font-size: 3rem;
    margin-bottom: 20px;
    color: #00ffff;
    transition: transform 0.3s, color 0.3s;
  }

  .service-card:hover .service-icon {
    transform: rotate(10deg) scale(1.2);
    color: #ff00ff;
  }

  .service-card h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #fff;
  }

  .service-card p {
    font-size: 1rem;
    color: #aaa;
    line-height: 1.5;
  }

  /* Optional: floating effect */
  .service-card {
    animation: float 4s ease-in-out infinite;
  }

  .service-card:nth-child(odd) { animation-delay: 0s; }
  .service-card:nth-child(even) { animation-delay: 2s; }

  @keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
  }

  @media(max-width: 900px) {
    section.services h2 { font-size: 2.5rem; }
  }
</style>
</head>
<body>

<section class="services">
  <h2>My Services</h2>
  <p>Explore my professional services. I offer a wide range of web development and design solutions with creativity, performance, and modern design principles.</p>

  <div class="services-grid">
    <div class="service-card">
      <div class="service-icon">💻</div>
      <h3>Web Development</h3>
      <p>Creating modern, responsive, and interactive websites using latest technologies.</p>
    </div>
    <div class="service-card">
      <div class="service-icon">🎨</div>
      <h3>UI/UX Design</h3>
      <p>Designing user-friendly interfaces with focus on aesthetics and usability.</p>
    </div>
    <div class="service-card">
      <div class="service-icon">⚡</div>
      <h3>Performance Optimization</h3>
      <p>Improving website speed, responsiveness, and overall performance.</p>
    </div>
    <div class="service-card">
      <div class="service-icon">🛠️</div>
      <h3>Custom Development</h3>
      <p>Building custom solutions tailored to your unique business requirements.</p>
    </div>
    <div class="service-card">
      <div class="service-icon">📱</div>
      <h3>Mobile Optimization</h3>
      <p>Ensuring seamless experience across all mobile devices and screen sizes.</p>
    </div>
    <div class="service-card">
      <div class="service-icon">🖌️</div>
      <h3>Graphic Design</h3>
      <p>Creating stunning visuals, banners, and branding materials for web and print.</p>
    </div>
    <div class="service-card">
      <div class="service-icon">🚀</div>
      <h3>SEO & Marketing</h3>
      <p>Optimizing websites to rank higher and attract more organic traffic.</p>
    </div>
    <div class="service-card">
      <div class="service-icon">🔒</div>
      <h3>Security & Maintenance</h3>
      <p>Keeping your website secure and up-to-date with regular maintenance.</p>
    </div>
  </div>
</section>

</body>
</html>

    </x-slot>
</x-navbar>
