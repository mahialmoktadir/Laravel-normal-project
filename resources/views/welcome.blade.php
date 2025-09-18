<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Welcome Page</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body, html { height: 100%; font-family: 'Poppins', sans-serif; overflow: hidden; }

  /* Fullscreen welcome */
  .welcome {
    position: relative;
    width: 100%;
    height: 100vh;
    background: radial-gradient(circle at center, #0b0c1e 0%, #000 100%);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: white;
    text-align: center;
    overflow: hidden;
  }

  /* Animated text */
  .welcome h1 {
    font-size: 4rem;
    margin-bottom: 20px;
    color: #00ffff;
    opacity: 0;
    animation: fadeInUp 1.5s forwards;
  }

  .welcome p {
    font-size: 1.2rem;
    color: #ccc;
    margin-bottom: 40px;
    opacity: 0;
    animation: fadeInUp 1.5s 0.5s forwards;
  }

  /* Button */
  .welcome .enter-btn {
    padding: 15px 40px;
    font-size: 1.2rem;
    border-radius: 50px;
    background: linear-gradient(45deg, #ff00ff, #00ffff);
    color: white;
    border: none;
    cursor: pointer;
    box-shadow: 0 0 20px #ff00ff88, 0 0 40px #00ffff88;
    opacity: 0;
    animation: fadeInUp 1.5s 1s forwards;
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .enter-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 50px #ff00ff, 0 0 80px #00ffff;
  }

  /* Fade in up animation */
  @keyframes fadeInUp {
    0% { opacity: 0; transform: translateY(50px); }
    100% { opacity: 1; transform: translateY(0); }
  }

  /* Floating background stars */
  .stars {
    position: absolute;
    width: 100%; height: 100%;
    top: 0; left: 0;
    background: url('https://raw.githubusercontent.com/mahi-port/starfield/main/stars.png') repeat;
    z-index: 0;
    animation: starMove 50s linear infinite;
    opacity: 0.5;
  }

  @keyframes starMove {
    0% { transform: translateY(0); }
    100% { transform: translateY(-1000px); }
  }

  /* Transition animation before main page */
  .overlay {
    position: fixed;
    top:0; left:0;
    width:100%; height:100%;
    background:#0b0c1e;
    z-index: 100;
    pointer-events: none;
    opacity:0;
    transition: opacity 1s ease;
  }

  .overlay.active {
    opacity:1;
  }
</style>
</head>
<body>

<div class="welcome">
  <div class="stars"></div>
  <h1>Welcome to My Universe</h1>
  <p>Experience the next level of creativity, design, and technology.</p>
  <button class="enter-btn" onclick="enterSite()">Enter Site</button>
</div>

<div class="overlay" id="overlay"></div>

<script>
  function enterSite(){
    const overlay = document.getElementById('overlay');
    overlay.classList.add('active');

    // Wait for animation then redirect
    setTimeout(()=>{
      window.location.href = "/home"; // Replace with your main website URL
    }, 1200);
  }

  // Optional: auto redirect after 5 seconds
  setTimeout(enterSite, 8000); // 8 seconds
</script>

</body>
</html>
