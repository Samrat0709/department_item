<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Change Password</title>
  <link rel="stylesheet" href="assets/modules/bootstrap/css/bootstrap.min.css">
  <script src="https://www.google.com/recaptcha/api.js" async defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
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
  </style>
</head>

<?php
// Start session
session_start();
include_once("../config/db_con.php");
include_once '../includes/otp_handler.php';
include_once '../send_email.php';
include_once './ajax/log_admin_activity.php';

if (!isset($_SESSION['UID'])) {
  header("location: /");
  die();
}

$admin_login = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM admin_login WHERE id= 1"));
$current_password = $admin_login['password'];
$admin_email = $admin_login['email'];

if (isset($_POST['submit'])) {
  $secretKey = $_ENV['RECAPTCHA_SECRET_KEY'];
  $recaptchaResponse = $_POST['g-recaptcha-response'];
  $verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
  $response = file_get_contents($verifyUrl . "?secret=" . $secretKey . "&response=" . $recaptchaResponse);

  if ($response === false) {
    showMessage($con, 'CAPTCHA Error', 'CAPTCHA verification failed. Please try again.', 'error', true, 'change_password');
  }

  $responseKeys = json_decode($response, true);

  if (!$responseKeys || !isset($responseKeys['success']) || $responseKeys['success'] !== true) {
    showMessage($con, 'CAPTCHA Failed', 'CAPTCHA verification failed. Please try again.', 'error', true, 'change_password');
  }

  // Generate OTP first (this was missing!)
  $otpResult = OTPHandler::createOTP($con, $admin_email);
  if (!$otpResult) {
    showMessage($con, 'OTP Error', 'Failed to generate OTP. Please try again.', 'error', true, 'change_password');
  }

  // Compare entered current password with stored password
  $entered_current_password = trim($_POST['current_password']); // Assuming this field exists

  // Use password_verify for hashed passwords, or direct comparison for plain text
  $password_match = password_verify($entered_current_password, $current_password) ||
    ($entered_current_password === $current_password);

  if ($password_match) {
    $subject = "Password Reset OTP - Shaligram Healing";
    $otp = $otpResult['otp'];
    $expiryMinutes = $otpResult['expires_in_minutes'];

    $messageHtml = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>OTP Verification</title>
            <style>
                body {
                    font-family: "Arial", sans-serif;
                    line-height: 1.6;
                    color: #333333;
                    margin: 0;
                    padding: 0;
                    background-color: #f9f9f9;
                }
        
                .email-container {
                    max-width: 600px;
                    margin: 0 auto;
                    background-color: #ffffff;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
                }
                
                .header {
                    background-color: #eee;
                    text-align: center;
                    padding: 10px 20px;
                }
                
                .logo {
                    max-width: 300px;
                    height: auto;
                    margin: 15px 0;
                }
                
                .email-body {
                    padding: 30px;
                    background-color: white;
                }
                
                .title {
                    color: #4c0a4c;
                    font-size: 24px;
                    margin-top: 0;
                    margin-bottom: 20px;
                    font-weight: bold;
                }
                
                .subtitle {
                    color: #5aaa47;
                    font-size: 20px;
                    margin-bottom: 20px;
                    font-weight: bold;
                }
                
                .otp-box {
                    background-color: #f1f8e9;
                    padding: 20px;
                    border-radius: 5px;
                    text-align: center;
                    margin: 20px 0;
                    font-size: 32px;
                    font-weight: bold;
                    letter-spacing: 8px;
                    color: #2E7D32;
                    border: 2px dashed #5aaa47;
                }
                
                .expiry-warning {
                    background-color: #fff3cd;
                    border: 1px solid #ffeaa7;
                    border-radius: 5px;
                    padding: 15px;
                    margin: 20px 0;
                    text-align: center;
                    color: #856404;
                }
                
                .note {
                    font-size: 14px;
                    color: #666;
                    margin-top: 20px;
                }
                
                .button {
                    display: inline-block;
                    background-color: #5aaa47;
                    color: white !important;
                    text-decoration: none;
                    padding: 12px 30px;
                    border-radius: 5px;
                    font-weight: bold;
                    margin-top: 20px;
                    text-align: center;
                    transition: background-color 0.3s;
                }
                
                .button:hover {
                    background-color: #4a8f3a;
                }
                
                .footer p {
                    margin:5px;
                }

                .footer {
                    background-color: #f7f7f7;
                    padding: 20px;
                    text-align: center;
                    color: #666;
                    font-size: 14px;
                    border-top: 3px solid #f18c20; 
                }
                
                .support-link {
                    color: #4c0a4c;
                    text-decoration: none;
                    font-weight: bold;
                }
                
                .support-link:hover {
                    text-decoration: underline;
                }
                
                .divider {
                    border-top: 1px solid #eee;
                    margin: 20px 0;
                }
            </style>
        </head>
        <body>
            
            <div class="email-container">
                <div class="header">
                    <img src="https://shaligramhealing.com/img/logo.png?v=1" alt="Shaligram Healing Logo" class="logo">
                </div>
                
                <div class="email-body">
                    <h1 class="title">Shaligram Healing</h1>
                    <h2 class="subtitle">Password Reset OTP</h2>
                    
                    <p>We received a request to reset your password. Please use the following One-Time Password (OTP) to verify your identity:</p>
                    
                    <div class="otp-box">' . $otp . '</div>
                    
                    <div class="expiry-warning">
                        <strong>⏰ Important:</strong> This OTP will expire in <strong>' . $expiryMinutes . ' minutes</strong>
                    </div>
                    
                    <p class="note">
                        <strong>Security Notice:</strong><br>
                        • This OTP is for one-time use only<br>
                        • Do not share this code with anyone<br>
                        • If you didn\'t request this reset, please contact support immediately
                    </p>
                    
                    <div class="divider"></div>
                    
                    <p>If you didn\'t request this password reset, please ignore this email or contact our support team immediately at <a href="mailto:support@shaligramhealing.com" class="support-link">support@shaligramhealing.com</a>.</p>
                    
                    <a href="https://shaligramhealing.com/verify_otp" class="button">Verify OTP Now</a>
                </div>
                
                <div class="footer">
                    <p>© ' . date('Y') . ' Shaligram Healing. All rights reserved.</p>
                    <p><em>Empower Your Inner Self</em></p>
                    <p>This is an automated message. Please do not reply to this email.</p>
                    <p><small>OTP generated at: ' . date('Y-m-d H:i:s T') . '</small></p>
                </div>
            </div>

        </body>
        </html>';

    $messagePlain = "Your OTP for password reset is: $otp\n\n"
      . "This OTP will expire in $expiryMinutes minutes.\n\n"
      . "If you didn't request this password reset, please contact support@shaligramhealing.com\n\n"
      . "Thank you,\nShaligram Healing Team\n\n"
      . "Generated at: " . date('Y-m-d H:i:s T');

    // Send email
    $sent = sendCustomEmail($admin_email, $subject, $messageHtml, $messagePlain);
    if ($sent) {
      showMessage($con, 'OTP Sent Successfully', 'OTP sent successfully! Check your email and verify within ' . $expiryMinutes . ' minutes.', 'success', true, 'verify_otp');
    } else {
      // Clear OTP session on email failure
      OTPHandler::clearOTPSession();
      showMessage($con, 'Email Failed', 'Failed to send OTP. Please try again.', 'error', true, 'change_password');
    }
  } else {
    showMessage($con, 'Password Mismatch', 'Current password does not match. Please try again.', 'error', true, 'change_password');
  }
}

function showMessage($con, $title, $message, $status, $redirect = false, $redirectUrl = './verify_otp')
{
  $log_password_update = logActivity($con, 'PASSWORD_CHANGE', $message, 'Password');
  if (!$log_password_update['success']) {
    error_log("Failed to log activity: " . $log_password_update['message']);
  }
?>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      Swal.fire({
        icon: "<?php echo $status ?>",
        title: "<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>",
        text: "<?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
      }).then(function() {
        <?php if ($redirect) { ?>
          window.location.href = "<?php echo htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8'); ?>";
        <?php } ?>
      });
    });
  </script>
<?php
  die();
}
?>

<body>
  <div id="app">
    <section class="section">
      <div class="container mt-5">
        <div class="row">
          <div class="col-12 col-sm-8 offset-sm-2 col-md-6 offset-md-3 col-lg-6 offset-lg-3 col-xl-4 offset-xl-4">
            <div class="login-brand">
              <img src="./assets/img/logo.png" alt="logo" width="200" class="shadow-sm rounded">
            </div>

            <div class="card card-primary">
              <div class="card-header">
                <h4>Change Password</h4>
              </div>

              <div class="card-body">
                <!--<p class="text-muted">We will send a link to reset your password</p>-->
                <form method="POST">
                  <div class="form-group">
                    <label for="password">Current Password</label>
                    <div class="input position-relative">
                      <input id="password" type="password" class="form-control" name="current_password" tabindex="2">
                      <button type="button" class="btn btn-light" id="password_toggle"><i class="fa-solid fa-eye"></i></button>
                    </div>
                    <div class="invalid-feedback">
                      please fill in your password
                    </div>
                  </div>

                  <div class="g-recaptcha my-2" data-sitekey="<?php echo $_ENV['RECAPTCHA_SITE_KEY'] ?>"></div>

                  <div class="form-group">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block" tabindex="4">
                      Send OTP
                    </button>
                  </div>
                </form>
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