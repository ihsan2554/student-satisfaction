<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Production System</title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background-color: #f9f9f9;
      background-image: radial-gradient(#d3d3d3 1px, transparent 1px);
      background-size: 20px 20px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      overflow: hidden;
    }

    .login-container {
      display: flex;
      height: 100vh;
      align-items: center;
      justify-content: center;
      padding: 20px;
      animation: smoothFade 1.2s ease;
    }

    @keyframes smoothFade {
      from {
        opacity: 0;
        transform: translateY(12px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* LOGIN BOX */
    .login-box {
      display: flex;
      width: 100%;
      max-width: 1000px;
      background: rgba(255, 255, 255, 0.96);
      border-radius: 16px;
      overflow: hidden;

      box-shadow:
        0 10px 30px rgba(0, 0, 0, 0.10),
        0 3px 8px rgba(0, 0, 0, 0.05);

      backdrop-filter: blur(10px);

      animation: boxAppear 1s cubic-bezier(.22, 1, .36, 1);
      transition:
        transform .45s ease,
        box-shadow .45s ease;
    }

    .login-box:hover {
      transform: translateY(-3px);
      box-shadow:
        0 18px 40px rgba(0, 0, 0, 0.14),
        0 4px 12px rgba(0, 0, 0, 0.08);
    }

    @keyframes boxAppear {
      from {
        opacity: 0;
        transform: translateY(25px) scale(.98);
      }

      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    /* LEFT SIDE */
    .login-form {
      flex: 1;
      padding: 50px;
      background: #fff;
      animation: formFade 1.3s ease;
    }

    @keyframes formFade {
      from {
        opacity: 0;
        transform: translateX(-20px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    .login-logo {
      text-align: center;
      margin-bottom: 25px;
    }

    .login-logo img {
      width: 70px;
      margin-bottom: 10px;
      transition:
        transform .6s cubic-bezier(.22, 1, .36, 1);
      will-change: transform;
    }

    .login-logo img:hover {
      transform: scale(1.08) rotate(3deg);
    }

    .login-logo h4 {
      font-weight: 700;
      color: #222;
      margin-bottom: 0;
    }

    .login-form h3 {
      font-weight: bold;
      margin-bottom: 10px;
      color: #111;
      animation: fadeUp 1s ease;
    }

    .login-form p {
      color: #666;
      font-size: 14px;
      margin-bottom: 30px;
      animation: fadeUp 1.1s ease;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(12px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* FORM */
    .form-group {
      position: relative;
      margin-bottom: 20px;
      animation: fadeUp 1.2s ease;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px 42px 12px 42px;
      font-size: 15px;
      border: 1px solid #d6dce5;
      background: #f8fafc;
      height: 52px;

      transition:
        border-color .35s ease,
        box-shadow .35s ease,
        background .35s ease,
        transform .35s ease;

      box-shadow: none !important;
    }

    .form-control:focus {
      background: #fff;
      border-color: #007bff;

      box-shadow:
        0 0 0 4px rgba(0, 123, 255, 0.12) !important;

      transform: translateY(-1px);
    }

    .form-group .fa-user,
    .form-group .fa-lock {
      position: absolute;
      top: 50%;
      left: 15px;
      transform: translateY(-50%);
      color: #8b8b8b;
      transition: color .35s ease;
      pointer-events: none;
    }

    .form-control:focus~.fa-user,
    .form-control:focus~.fa-lock {
      color: #007bff;
    }

    .toggle-password {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      cursor: pointer;
      color: #8b8b8b;

      transition:
        color .3s ease,
        transform .3s ease;
    }

    .toggle-password:hover {
      color: #007bff;
      transform: translateY(-50%) scale(1.08);
    }

    /* BUTTON */
    .btn-login {
      width: 100%;
      border-radius: 10px;
      padding: 13px;
      font-weight: bold;
      border: none;
      color: #fff;

      background: linear-gradient(45deg, #007bff, #0056d2);

      box-shadow:
        0 8px 20px rgba(0, 123, 255, 0.22);

      transition:
        transform .35s cubic-bezier(.22, 1, .36, 1),
        box-shadow .35s ease,
        background .35s ease;

      animation: fadeUp 1.3s ease;
    }

    .btn-login:hover {
      background: linear-gradient(45deg, #0056d2, #007bff);

      transform: translateY(-2px);

      box-shadow:
        0 14px 26px rgba(0, 123, 255, 0.30);
    }

    .btn-login:active {
      transform: scale(.98);
    }

    /* RIGHT SIDE */
    .login-banner {
      flex: 1.3;
      position: relative;
      overflow: hidden;
      background: #eaf2ff;
    }

    .login-banner::after {
      content: "";
      position: absolute;
      inset: 0;
      background:
        linear-gradient(to top,
          rgba(0, 0, 0, 0.12),
          rgba(0, 0, 0, 0.02));
      z-index: 2;
    }

    .login-banner img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;

      opacity: 0;

      transform: scale(1.08);

      transition:
        opacity 2.2s cubic-bezier(.22, 1, .36, 1),
        transform 7s ease;

      will-change: opacity, transform;

      backface-visibility: hidden;
    }

    .login-banner img.active {
      opacity: 1;
      transform: scale(1);
      z-index: 1;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
      .login-box {
        flex-direction: column;
      }

      .login-banner {
        display: none;
      }

      .login-form {
        padding: 40px 30px;
      }
    }

    @media (max-width: 576px) {

      body {
        overflow-y: auto;
      }

      .login-container {
        padding: 15px;
      }

      .login-form {
        padding: 35px 22px;
      }

      .login-form h3 {
        font-size: 28px;
      }

      .login-logo h4 {
        font-size: 24px;
      }
    }
  </style>
</head>

<body>

<div class="login-container">

    <div class="login-box">

      <!-- LEFT SIDE -->
      <div class="login-form">

        <div class="login-logo">
          <img src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEhErtL0Fm3PdxZq0LyweJYsL61WuPR8i9DgR8vHgsv49z0Z-7G8Gf6311f9cM9Fa_IPkqZAwHYcs16cv1eSFWbDp3MOpYSPFodQBE6KJDgn9qAyWlNcalNRwNwwJ1LPLy_tlUxMINzpcK2PjA_hRmIwVa-7Ytsxhzqx1-ILAl62eHaD3Sm2KmRfwe56Nn1a/s512/community_14763588.png" alt="Monitoring System">
          <h4>Monitoring System</h4>
        </div>

        <h3>Login</h3>

        <p>Enter your username and password</p>

        <form action="<?= site_url('login/'); ?>" method="post">

          <!-- USERNAME -->
          <div class="form-group">

            <input
              type="text"
              class="form-control"
              name="username"
              placeholder="Enter username"
              autofocus
              required>

            <i class="fa fa-user"></i>

          </div>

          <!-- PASSWORD -->
          <div class="form-group">

            <input
              id="password-field"
              type="password"
              class="form-control"
              name="password"
              placeholder="Enter password"
              required>

            <i class="fa fa-lock"></i>

            <i class="fa fa-eye toggle-password" onclick="togglePassword()"></i>

          </div>

          <!-- BUTTON -->
          <button type="submit" class="btn btn-login">
            Login
          </button>

        </form>

      </div>

      <!-- RIGHT SIDE -->
      <div class="login-banner">

        <img
          src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEh4LdRIdL6JxX529ST69OxJDCBdfR7ANjppNEd2fovmUSLi6szuKI_wnhK5zBuJRvDqdsOPgMkHeNxQiJh2Ph65vcJ4R94RW_ERztABJQaqRmEVsIyqbigcP6DIh9-Wy15iG1w5e6VwN-fJXXKEJynd7BlaLGXKfGnw_9fxYeEjkqPNq0Z_51zin-_jVsih/s1536/a22.png"
          class="active">

        <img
          src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEgvpFI870q2szLn9w33cy7bigm7SIYBhwjz3Ac-0VH_1rU6Ltw_3CXtBWGOoXUUOKk7ghZDNFMnp7qNW1FCHKpjDPrebF7253OFojwDb3LnUULJxo_wI-erUU88qT9hwAWx1c_jOth3KPPlEbU26Qt9LPRUDWgSGVU5-hyBY9RlYjFHzGuGzC_onVXRry1Z/s1626/d7db31b0-9eee-493d-b69f-1393879f6cfa.png">

      </div>

    </div>

  </div>

  <script>
    // SLIDESHOW SUPER SMOOTH
    const slides = document.querySelectorAll('.login-banner img');

    let index = 0;

    setInterval(() => {

      slides[index].classList.remove('active');

      index = (index + 1) % slides.length;

      slides[index].classList.add('active');

    }, 5500);

    // SHOW / HIDE PASSWORD
    function togglePassword() {

      let passwordField = document.getElementById("password-field");

      let toggleIcon = document.querySelector(".toggle-password");

      if (passwordField.type === "password") {

        passwordField.type = "text";

        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");

      } else {

        passwordField.type = "password";

        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
      }
    }
  </script>

</body>

</html>