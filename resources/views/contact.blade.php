<x-navbar>
    <x-slot name="title">
        Contact Page
    </x-slot>
    <x-slot name="hero">
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact</title>
  <style>
    body {
      margin-top: 10%;
      font-family: "Poppins", sans-serif;
      color: #fff;
      text-align: center;
      padding: 50px 20px;
    }
    h1 {
      font-size: 2.5rem;
      color: #38bdf8;
      margin-bottom: 20px;
    }
    p {
      color: #e2e8f0;
      margin-bottom: 30px;
    }
    .contact-form {
      background: rgba(30, 41, 59, 0.9);
      padding: 30px;
      border-radius: 15px;
      max-width: 500px;
      margin: auto;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
    }
    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: none;
      border-radius: 8px;
      outline: none;
      font-size: 1rem;
    }
    .contact-form button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      background: #38bdf8;
      color: #0f172a;
      transition: 0.3s;
    }
    .contact-form button:hover {
      background: #0ea5e9;
    }
  </style>
</head>
<body>
  <h1>Contact Me</h1>
  <p>If you’d like to work together or have any questions, feel free to reach out!</p>
  <form action="/send" method="post" class="contact-form">
    @csrf
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="text" name="phone" placeholder="Your Phone" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <textarea rows="5" name="message" placeholder="Your Message" required></textarea>
    <button type="submit">Send Message</button>
  </form>
</body>
</html>

    </x-slot>
</x-navbar>
