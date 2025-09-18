<x-navbar>
    <x-slot name="title">
        About Page
    </x-slot>

    <x-slot name="hero">
       <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Me</title>
  <style>
    body {
      margin-top: 60px;
      font-family: 'Poppins', sans-serif;
      background-color: #f4f4f9;
      color: #333;
      line-height: 1.6;
    }

    header {
      background-color: #4a90e2;
      color: white;
      padding: 60px 20px;
      text-align: center;
    }

    header h1 {
      font-size: 3rem;
      margin-bottom: 10px;
    }

    header p {
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto;
    }

    .about-container {
      display: flex;
      flex-wrap: wrap;
      max-width: 1200px;
      margin: 50px auto;
      padding: 0 20px;
      gap: 40px;
      align-items: center;
      justify-content: center;
    }

    .about-image {
      flex: 1;
      min-width: 300px;
      text-align: center;
    }

    .about-image img {
      width: 80%;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }

    .about-image img:hover {
      transform: scale(1.05);
    }

    .about-content {
      flex: 1.5;
      min-width: 300px;
    }

    .about-content h2 {
      font-size: 2.5rem;
      color: #4a90e2;
      margin-bottom: 20px;
    }

    .about-content p {
      margin-bottom: 20px;
      font-size: 1.1rem;
      color: #555;
    }

    .highlights {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .highlight-card {
      flex: 1;
      min-width: 150px;
      background-color: #fff;
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
      transition: transform 0.3s, box-shadow 0.3s;
      text-align: center;
    }

    .highlight-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .highlight-card h3 {
      margin-bottom: 10px;
      color: #4a90e2;
    }

    .highlight-card p {
      font-size: 0.95rem;
      color: #777;
    }

    .btn-download {
      display: inline-block;
      margin-top: 30px;
      padding: 12px 30px;
      background-color: #4a90e2;
      color: white;
      border-radius: 50px;
      text-decoration: none;
      font-size: 1rem;
      transition: background-color 0.3s;
    }

    .btn-download:hover {
      background-color: #357ABD;
    }

    @media(max-width: 900px){
      .about-container {
        flex-direction: column-reverse;
        text-align: center;
      }

      .about-content h2 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>About Me</h1>
    <p>Learn more about who I am, my skills, and what I do. I am passionate about creating clean, functional, and visually appealing designs for the web.</p>
  </header>

  <section class="about-container">
    <div class="about-content">
      <h2>Hi, I'm MaHi</h2>
      <p>I am a dedicated web developer and designer with experience in building modern, responsive, and user-friendly websites. I enjoy turning ideas into reality through clean and creative designs.</p>
      <p>My goal is to create web experiences that are not only functional but also aesthetically pleasing. I continuously learn new technologies to improve my skills and deliver high-quality results.</p>

      <div class="highlights">
        <div class="highlight-card">
          <h3>Experience</h3>
          <p>3+ years in web development and design.</p>
        </div>
        <div class="highlight-card">
          <h3>Projects</h3>
          <p>Completed 50+ projects for clients worldwide.</p>
        </div>
        <div class="highlight-card">
          <h3>Skills</h3>
          <p>HTML, CSS, JavaScript, React, Tailwind CSS</p>
        </div>
      </div>

      <a href="#" class="btn-download">Download Resume</a>
    </div>
  </section>

</body>
</html>

    </x-slot>
</x-navbar>
