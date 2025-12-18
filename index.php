<?php
// Set security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
session_start();
include_once("./config/db_con.php");

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // reCAPTCHA secret key
  $secretKey = $_ENV['SECRET_KEY'];
  // reCAPTCHA response from the form
  $recaptchaResponse = $_POST['g-recaptcha-response'];

  // Verify the reCAPTCHA response with Google
  $verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
  $response = file_get_contents($verifyUrl . "?secret=" . $secretKey . "&response=" . $recaptchaResponse);
  $responseKeys = json_decode($response, true);

  // Check if reCAPTCHA verification passed
  if ($responseKeys['success']) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use prepared statement to prevent SQL injection
    $sql = $con->prepare("SELECT * FROM admin WHERE email = ?");
    $sql->bind_param('s', $email);
    if (!$sql->execute()) {
      $msg = "Failed to execute request try again";
    }
    $result = $sql->get_result();
    if ($result->num_rows == 0) {
      $msg = "Wrong email entered";
    }

    $data = $result->fetch_assoc();
    if (password_verify($password, $data['password'])) {
      session_regenerate_id();
      $_SESSION['UID'] = $data['id'];
      header('location: ./dashboard');
      die();
    } else {
      $msg = "Wrong password";
    }
    $sql->close();
  } else {
    $msg = "CAPTCHA verification failed. Please try again.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Login</title>
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <!-- General CSS Files -->
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="assets/modules/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <!-- Template CSS -->
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    #password_toggle {
      position: absolute;
      top: 0;
      right: 0;
      height: 100%;
      border: 1px solid black;

    }

    .input {
      overflow: hidden;
    }

    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: #0500053d;
    }

    body {
      position: relative;
      height: 101vh;
      background: url('./assets/img/login-bg.jpg') no-repeat center center/cover;
    }
  </style>
</head>

<body>
  <div id="app">
    <section class="section">
      <div class="container pt-5">
        <div class="row">
          <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
            <div class="card card-dark">
              <div class="card-header text-success">
                <h4 class="d-inline-block border-bottom"><i class="fa-solid fa-user-lock"></i>Admin Login</h4>
              </div>

              <div class="card-body">
                <form method="POST" action="#" class="needs-validation" novalidate="">
                  <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" class="form-control" placeholder="Enter your email" name="email" tabindex="1" autofocus>
                    <div class="invalid-feedback">
                      Please fill in your email
                    </div>
                  </div>

                  <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input position-relative">
                      <input id="password" type="password" class="form-control" placeholder="Enter your password" name="password" tabindex="2">
                      <button type="button" class="btn btn-light" id="password_toggle"><i class="fa-solid fa-eye"></i></button>
                    </div>
                    <div class="invalid-feedback">
                      please fill in your password
                    </div>
                  </div>
                  <div class="g-recaptcha" data-sitekey="<?php echo $_ENV['SITE_KEY'] ?>"></div>

                  <div class="form-group">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                      Login
                    </button>
                    <span style="color:red;"><?php echo $msg; ?></span>
                  </div>
                </form>
              </div>

            </div>
          </div>
        </div>
      </div>
  </div>
  </section>
  </div>
  <script>
    const passwordToggle = document.querySelector('#password_toggle');
    const passwordInput = document.querySelector('#password');

    passwordToggle.addEventListener('click', () => {
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
      } else {
        passwordInput.type = 'password';
      }
    })
  </script>
</body>

</html>