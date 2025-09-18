<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title }}</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: #0f172a;
      color: #fff;
    }

    nav {
      width: 100%;
      height: 70px;
      background: #1e293b;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 40px;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1000;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    }

    nav .logo {
      font-size: 1.6rem;
      font-weight: 700;
      color: #38bdf8;
      letter-spacing: 1px;
      text-decoration: none;
    }

    nav ul {
      display: flex;
      list-style: none;
      gap: 25px;
    }

    nav ul li a {
      text-decoration: none;
      color: #fff;
      font-size: 1rem;
      font-weight: 500;
      position: relative;
      transition: 0.3s;
    }

    nav ul li a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: -5px;
      width: 0;
      height: 2px;
      background: #38bdf8;
      transition: width 0.3s;
    }

    nav ul li a:hover::after,
    nav ul li a.active::after {
      width: 100%;
    }

    nav ul li a:hover {
      color: #38bdf8;
    }

    /* Hamburger */
    .hamburger {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
    }

    .hamburger span {
      width: 25px;
      height: 3px;
      background: #fff;
      border-radius: 5px;
      transition: 0.3s;
    }

    /* Mobile Menu */
    @media (max-width: 768px) {
      nav ul {
        position: absolute;
        top: 70px;
        left: -100%;
        flex-direction: column;
        background: #1e293b;
        width: 100%;
        text-align: center;
        transition: left 0.3s ease-in-out;
        padding: 20px 0;
      }

      nav ul.active {
        left: 0;
      }

      .hamburger {
        display: flex;
      }
    }
  </style>
</head>

<body>
  <nav>
    <a href="/" class="logo"><div>Moktadir</div></a>
    <ul>
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('services') }}">Services</a></li>
      <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
      <li><a href="{{ route('about') }}">About</a></li>
      <li><a href="{{ route('contact') }}">Contact</a></li>
    </ul>
    <div class="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </nav>
  <div>{{ $hero }}</div>

  <script>
    const hamburger = document.querySelector(".hamburger");
    const navMenu = document.querySelector("nav ul");
    const menuLinks = document.querySelectorAll("nav ul li a");

    // Hamburger toggle
    hamburger.addEventListener("click", () => {
      navMenu.classList.toggle("active");
      hamburger.classList.toggle("open");
    });

    // Set active link based on current URL
    menuLinks.forEach(link => {
      if (link.href === window.location.href) {
        link.classList.add("active");
      }
    });

    // Click event to switch active underline
    menuLinks.forEach(link => {
      link.addEventListener("click", () => {
        menuLinks.forEach(l => l.classList.remove("active"));
        link.classList.add("active");

        // Close mobile menu on link click
        if (navMenu.classList.contains("active")) {
          navMenu.classList.remove("active");
          hamburger.classList.remove("open");
        }
      });
    });
  </script>
</body>

</html>
