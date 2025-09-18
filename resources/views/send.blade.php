<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Message Sent</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Poppins', sans-serif;
    background: radial-gradient(circle at center, #0b0c1e, #000);
    color: #fff;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
  }

  .success-box {
    background: #111;
    padding: 50px 40px;
    border-radius: 25px;
    text-align: center;
    box-shadow: 0 0 30px #00ffff88, 0 0 60px #ff00ff88;
    position: relative;
    overflow: hidden;
    animation: fadeIn 1.5s ease forwards;
  }

  .success-box::before {
    content: "";
    position: absolute;
    width: 200%;
    height: 200%;
    background: linear-gradient(60deg, #ff00ff, #00ffff, #ff00ff);
    top: -50%; left: -50%;
    transform: rotate(45deg);
    opacity: 0.15;
    animation: rotateBG 10s linear infinite;
    border-radius: 50%;
  }

  @keyframes rotateBG {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  @keyframes fadeIn {
    0% { opacity: 0; transform: scale(0.8); }
    100% { opacity: 1; transform: scale(1); }
  }

  .success-icon {
    font-size: 5rem;
    color: #00ff99;
    margin-bottom: 20px;
    animation: pop 0.5s ease forwards;
  }

  @keyframes pop {
    0% { transform: scale(0); }
    80% { transform: scale(1.2); }
    100% { transform: scale(1); }
  }

  .success-box h2 {
    font-size: 2.5rem;
    color: #00ffff;
    margin-bottom: 15px;
    text-shadow: 0 0 10px #00ffff, 0 0 30px #ff00ff;
  }

  /* .success-box p {
    font-size: 1.2rem;
    color: #ccc;
    margin-bottom: 30px;
    line-height: 1.6;
  }

    .enter-btn {
    padding: 15px 40px;
    font-size: 1.2rem;
    border-radius: 50px;
    background: linear-gradient(45deg, #ff00ff, #00ffff);
    color: white;
    border: none;
    cursor: pointer;
    box-shadow: 0 0 20px #ff00ff88, 0 0 40px #00ffff88;
    animation: fadeInUp 1.5s 1s forwards;
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .enter-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 50px #ff00ff, 0 0 80px #00ffff;
  } */


</style>
</head>
<body>

<div class="success-box">
  <div class="success-icon">✅</div>
  <h2>Message Sent!</h2>
  <p>Thank you for reaching out. Your message has been successfully sent. I will get back to you as soon as possible.</p>
  {{-- <button class="enter-btn" onclick="enterSite()">Enter Site</button> --}}
</div>

{{-- <script>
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
</script> --}}
</body>
</html>
