<x-navbar>
    <x-slot name="title">
        Home Page
    </x-slot>

    <x-slot name="hero">
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Epic Hero Section</title>
            <style>
                * {
                    margin: 0;
                    padding: 0;
                    box-sizing: border-box;
                }

                body {
                    font-family: 'Poppins', sans-serif;
                    background: #0d0d0d;
                    color: white;
                    overflow-x: hidden;
                }

                .hero {
                    height: 100vh;
                    display: flex;
                    flex-direction: column;
                    justify-content: center;
                    align-items: center;
                    text-align: center;
                    position: relative;
                    overflow: hidden;
                    padding: 20px;
                }

                /* Background glowing effect */
                .hero::before {
                    content: '';
                    position: absolute;
                    width: 200%;
                    height: 200%;
                    background: radial-gradient(circle, #ff00ff33, #00ffff22, transparent);
                    animation: moveBg 12s linear infinite;
                    z-index: 0;
                }

                @keyframes moveBg {
                    0% {
                        transform: translate(-20%, -20%);
                    }

                    50% {
                        transform: translate(20%, 20%);
                    }

                    100% {
                        transform: translate(-20%, -20%);
                    }
                }

                .hero h1 {
                    font-size: 3rem;
                    font-weight: 800;
                    color: white;
                    overflow: hidden;
                    white-space: nowrap;
                    border-right: 3px solid #00ffff;
                    width: 0ch;
                    animation: typing 2.8s steps(28, end) forwards, blink 0.7s step-end infinite;
                    z-index: 1;
                    position: relative;
                }

                @keyframes typing {
                    from {
                        width: 0ch;
                    }

                    to {
                        width: 28ch;
                    }
                }

                @keyframes blink {
                    50% {
                        border-color: transparent;
                    }
                }

                /* Hide cursor after typing ends */
                .hero h1.finished {
                    border-right: none;
                    animation: typing 2.8s steps(28, end) forwards;
                    /* only typing */
                }

                /* Fade-up entry */
                .fade-up {
                    opacity: 0;
                    transform: translateY(30px);
                    animation: fadeUp 0.8s forwards;
                }

                @keyframes fadeUp {
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }

                .hero p {
                    font-size: 1.1rem;
                    margin-top: 15px;
                    color: #ccc;
                    max-width: 600px;
                    animation-delay: 3s;
                    /* shorter delay */
                }

                .btn {
                    margin-top: 25px;
                    padding: 14px 36px;
                    border: none;
                    font-size: 1.05rem;
                    border-radius: 50px;
                    background: linear-gradient(45deg, #ff00ff, #00ffff);
                    color: white;
                    cursor: pointer;
                    transition: 0.4s ease;
                    box-shadow: 0 0 20px #ff00ff88;
                    animation-delay: 3.4s;
                    /* earlier */
                }

                .btn:hover {
                    transform: scale(1.1) rotate(2deg);
                    box-shadow: 0 0 40px #ff00ff, 0 0 80px #00ffff;
                    background: linear-gradient(45deg, #00ffff, #ff00ff);
                }

                /* Floating lights */
                .light {
                    position: absolute;
                    width: 120px;
                    height: 120px;
                    background: radial-gradient(circle, #ffffff22, transparent);
                    border-radius: 50%;
                    animation: float 6s ease-in-out infinite, fadeIn 1.2s forwards;
                    z-index: 0;
                    opacity: 0;
                }

                .light:nth-child(1) {
                    top: 10%;
                    left: 15%;
                    animation-delay: 0s, 0.3s;
                }

                .light:nth-child(2) {
                    bottom: 15%;
                    right: 20%;
                    animation-delay: 2s, 0.6s;
                }

                .light:nth-child(3) {
                    top: 40%;
                    right: 30%;
                    animation-delay: 4s, 0.9s;
                }

                @keyframes float {

                    0%,
                    100% {
                        transform: translateY(0) scale(1);
                        opacity: 0.6;
                    }

                    50% {
                        transform: translateY(-40px) scale(1.2);
                        opacity: 1;
                    }
                }

                @keyframes fadeIn {
                    to {
                        opacity: 1;
                    }
                }

                /* Neon Cards */
                .cards {
                    display: flex;
                    gap: 20px;
                    margin-top: 40px;
                    flex-wrap: wrap;
                    justify-content: center;
                    z-index: 1;
                    position: relative;
                }

                .card {
                    background: #111;
                    padding: 20px;
                    border-radius: 15px;
                    width: 240px;
                    text-align: left;
                    position: relative;
                    border: 2px solid transparent;
                    background-clip: padding-box;
                    box-shadow: 0 0 20px #ff00ff44;
                    transition: 0.4s;
                    overflow: hidden;
                    opacity: 0;
                    transform: translateY(30px);
                }

                .card::before {
                    content: "";
                    position: absolute;
                    inset: 0;
                    border-radius: 15px;
                    padding: 2px;
                    background: linear-gradient(45deg, #ff00ff, #00ffff, #ff00ff);
                    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
                    -webkit-mask-composite: xor;
                    mask-composite: exclude;
                }

                .card.show {
                    animation: fadeUp 0.8s forwards;
                }

                .card:hover {
                    transform: translateY(-10px) scale(1.05);
                    box-shadow: 0 0 30px #ff00ff, 0 0 60px #00ffff;
                }

                .card h3 {
                    margin-bottom: 10px;
                    color: #00ffff;
                    text-shadow: 0 0 10px #00ffff;
                }

                .card p {
                    font-size: 0.95rem;
                    color: #ccc;
                }
            </style>
        </head>

        <body>
            <section class="hero">
                <div class="light"></div>
                <div class="light"></div>
                <div class="light"></div>

                <h1>⚡ Hi im MaHi Al-Moktadir ⚡</h1>
                <p class="fade-up">Experience modern design with lighting effects, glowing cards, hover animations, and
                    more futuristic vibes.</p>
                <button class="btn fade-up">Get Started</button>

                <!-- Extra Neon Cards -->
                <div class="cards">
                    <div class="card">
                        <h3>🚀 Fast Performance</h3>
                        <p>Optimized with smooth animations, lightning speed, and futuristic UI.</p>
                    </div>
                    <div class="card">
                        <h3>✨ Modern Design</h3>
                        <p>Neon glow, lighting effects, and hover animations for the best look.</p>
                    </div>
                    <div class="card">
                        <h3>🎨 Creative Style</h3>
                        <p>Unique, eye-catching design with glowing elements and animated highlights.</p>
                    </div>
                </div>
            </section>

            <script>
                // Show cards quicker after typing
                window.addEventListener("load", () => {
                    const cards = document.querySelectorAll(".card");
                    cards.forEach((card, i) => {
                        setTimeout(() => {
                            card.classList.add("show");
                        }, 3800 + i * 300); // shorter delay + stagger
                    });
                });

                const heading = document.querySelector(".hero h1");
                setTimeout(() => {
                    heading.classList.add("finished");
                }, 2800); // match typing duration
            </script>
        </body>

        </html>
    </x-slot>
</x-navbar>
