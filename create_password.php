<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>Create New Password</title>
  <link rel="stylesheet" href="assets/modules/bootstrap/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="shortcut icon" href="./assets/img/icon.png" type="image/x-icon">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    .password-toggle {
      position: absolute;
      top: 50%;
      right: 15px;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #6c757d;
      cursor: pointer;
      z-index: 10;
    }
    
    .password-toggle:hover {
      color: #495057;
    }
    
    .input-wrapper {
      position: relative;
    }
    
    .card {
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border: none;
    }
    
    .card-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      border-bottom: none;
    }
    
    .login-brand img {
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.1));
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
      transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
    }
    
    .form-control:focus {
      border-color: #667eea;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
    
    .password-strength {
      margin-top: 10px;
    }
    
    .strength-bar {
      height: 4px;
      background-color: #e9ecef;
      border-radius: 2px;
      overflow: hidden;
      margin-top: 5px;
    }
    
    .strength-fill {
      height: 100%;
      transition: all 0.3s ease;
    }
    
    .strength-weak { background-color: #dc3545; width: 25%; }
    .strength-fair { background-color: #ffc107; width: 50%; }
    .strength-good { background-color: #fd7e14; width: 75%; }
    .strength-strong { background-color: #28a745; width: 100%; }
    
    .password-requirements {
      font-size: 0.875rem;
      margin-top: 10px;
    }
    
    .requirement {
      display: flex;
      align-items: center;
      margin-bottom: 2px;
    }
    
    .requirement i {
      margin-right: 8px;
      width: 16px;
    }
    
    .req-met { color: #28a745; }
    .req-unmet { color: #dc3545; }
  </style>
</head>

<?php
// session Start
session_start();
include_once("../config/db_con.php");
include_once './ajax/log_admin_activity.php';
include_once '../includes/otp_handler.php';
include_once '../includes/password_handler.php';

if (!isset($_SESSION['UID'])) {
  header("location: ./");
  die();
}

$email = isset($_SESSION['EMAIL']) ? $_SESSION['EMAIL'] : '';

// Redirect if no email in session (invalid access)
if (empty($email)) {
    header("Location: ./change_password");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_password'])) {
  $password = trim($_POST['password']);
  $confirm_password = trim($_POST['confirm_password']);

  // Validate password strength
  $validation = PasswordHandler::validatePassword($password);
  if (!$validation['valid']) {
    showMessage('Password Too Weak', implode('. ', $validation['errors']), 'error', true, 'create_password');
  }

  // Check if passwords match
  if ($password !== $confirm_password) {
    showMessage('Password Mismatch', 'Passwords do not match. Please try again.', 'error', true, 'create_password');
  }

  // Hash the password
  $hashedPassword = PasswordHandler::hashPassword($password);
  if (!$hashedPassword) {
    showMessage('Processing Error', 'Failed to process password. Please try again.', 'error', true, 'create_password');
  }

  // Update password in database
  try {
    $stmt = mysqli_prepare($con, "UPDATE admin_login SET password = ? WHERE id = 1");
    if (!$stmt) {
      throw new Exception('Failed to prepare statement: ' . mysqli_error($con));
    }

    mysqli_stmt_bind_param($stmt, "s", $hashedPassword);
    $result = mysqli_stmt_execute($stmt);

    if (!$result) {
      throw new Exception('Failed to update password: ' . mysqli_stmt_error($stmt));
    }

    $affectedRows = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($affectedRows > 0) {
      OTPHandler::clearOTPSession();
      // Log the activity
      if (function_exists('logActivity')) {
        logActivity($con, 'PASSWORD_CHANGE', 'Admin password updated successfully', 'Password');
      }
      unset($_SESSION['UID']);
      showMessage('Success', 'Password updated successfully! You will be redirected to login.', 'success', true, './');
    } else {
      showMessage('Update Failed', 'Failed to update password. Please try again.', 'error', true, 'create_password');
    }

  } catch (Exception $e) {
    error_log('Password update error: ' . $e->getMessage());
    showMessage('Database Error', 'Failed to update password. Please try again.', 'error', true, 'create_password');
  }
}

function showMessage($title, $message, $status, $redirect = false, $redirectUrl = './create_password')
{
?>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      Swal.fire({
        icon: "<?php echo htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>",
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
            <div class="login-brand text-center mb-4">
              <img src="./assets/img/logo.png" alt="logo" width="200" class="shadow-sm rounded">
            </div>

            <div class="card card-primary">
              <div class="card-header text-center">
                <h4><i class="fa-solid fa-key"></i> Create New Password</h4>
              </div>

              <div class="card-body">
                <div class="text-center text-success mb-4">
                  <i class="fa-solid fa-shield-check fa-2x mb-2"></i><br>
                  <small class="text-muted">Create a strong password for:</small><br>
                  <strong><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>

                <form method="POST" id="passwordForm">
                  <div class="form-group mb-4">
                    <label for="password" class="form-label fw-bold">New Password</label>
                    <div class="input-wrapper">
                      <input id="password" type="password" class="form-control" name="password" required>
                      <button type="button" class="password-toggle" id="password_toggle_1">
                        <i class="fa-solid fa-eye"></i>
                      </button>
                    </div>
                    
                    <!-- Password Strength Indicator -->
                    <div class="password-strength" id="passwordStrength">
                      <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">Password Strength:</small>
                        <small id="strengthText" class="text-muted">Enter password</small>
                      </div>
                      <div class="strength-bar">
                        <div class="strength-fill" id="strengthFill"></div>
                      </div>
                    </div>
                    
                    <!-- Password Requirements -->
                    <div class="password-requirements">
                      <div class="requirement" id="req-length">
                        <i class="fa-solid fa-times req-unmet"></i>
                        <span>At least 8 characters</span>
                      </div>
                      <div class="requirement" id="req-lowercase">
                        <i class="fa-solid fa-times req-unmet"></i>
                        <span>One lowercase letter</span>
                      </div>
                      <div class="requirement" id="req-uppercase">
                        <i class="fa-solid fa-times req-unmet"></i>
                        <span>One uppercase letter</span>
                      </div>
                      <div class="requirement" id="req-number">
                        <i class="fa-solid fa-times req-unmet"></i>
                        <span>One number</span>
                      </div>
                      <div class="requirement" id="req-special">
                        <i class="fa-solid fa-times req-unmet"></i>
                        <span>One special character</span>
                      </div>
                    </div>
                  </div>

                  <div class="form-group mb-4">
                    <label for="cnf_password" class="form-label fw-bold">Confirm Password</label>
                    <div class="input-wrapper">
                      <input id="cnf_password" type="password" class="form-control" name="confirm_password" required>
                      <button type="button" class="password-toggle" id="password_toggle_2">
                        <i class="fa-solid fa-eye"></i>
                      </button>
                    </div>
                    <div id="confirmError" class="text-danger mt-2" style="display: none;">
                      <small><i class="fa-solid fa-exclamation-circle"></i> Passwords do not match</small>
                    </div>
                    <div id="confirmSuccess" class="text-success mt-2" style="display: none;">
                      <small><i class="fa-solid fa-check-circle"></i> Passwords match</small>
                    </div>
                  </div>

                  <div class="form-group">
                    <button type="submit" name="submit" class="btn btn-primary btn-lg w-100" id="submitBtn" disabled>
                      <span class="btn-text">
                        <i class="fa-solid fa-lock"></i> Update Password
                      </span>
                      <span class="btn-loading d-none">
                        <i class="fa-solid fa-spinner fa-spin"></i> Updating...
                      </span>
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <div class="text-center mt-3">
              <small class="text-muted">
                <i class="fa-solid fa-info-circle"></i> Your password will be securely encrypted
              </small>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <script>
    // Password visibility toggles
    document.getElementById('password_toggle_1').addEventListener('click', function() {
      const passwordInput = document.getElementById('password');
      const icon = this.querySelector('i');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.className = 'fa-solid fa-eye-slash';
      } else {
        passwordInput.type = 'password';
        icon.className = 'fa-solid fa-eye';
      }
    });

    document.getElementById('password_toggle_2').addEventListener('click', function() {
      const passwordInput = document.getElementById('cnf_password');
      const icon = this.querySelector('i');
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.className = 'fa-solid fa-eye-slash';
      } else {
        passwordInput.type = 'password';
        icon.className = 'fa-solid fa-eye';
      }
    });

    // Password strength checker
    function checkPasswordStrength(password) {
      let score = 0;
      const requirements = {
        length: password.length >= 8,
        lowercase: /[a-z]/.test(password),
        uppercase: /[A-Z]/.test(password),
        number: /[0-9]/.test(password),
        special: /[^a-zA-Z0-9]/.test(password)
      };

      // Update requirement indicators
      Object.keys(requirements).forEach(req => {
        const element = document.getElementById(`req-${req}`);
        const icon = element.querySelector('i');
        
        if (requirements[req]) {
          icon.className = 'fa-solid fa-check req-met';
          score++;
        } else {
          icon.className = 'fa-solid fa-times req-unmet';
        }
      });

      return { score, requirements };
    }

    function updateStrengthIndicator(score) {
      const strengthFill = document.getElementById('strengthFill');
      const strengthText = document.getElementById('strengthText');
      
      strengthFill.className = 'strength-fill';
      
      if (score === 0) {
        strengthText.textContent = 'Enter password';
      } else if (score <= 2) {
        strengthFill.classList.add('strength-weak');
        strengthText.textContent = 'Weak';
      } else if (score <= 3) {
        strengthFill.classList.add('strength-fair');
        strengthText.textContent = 'Fair';
      } else if (score <= 4) {
        strengthFill.classList.add('strength-good');
        strengthText.textContent = 'Good';
      } else {
        strengthFill.classList.add('strength-strong');
        strengthText.textContent = 'Strong';
      }
    }

    function validateForm() {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('cnf_password').value;
      const submitBtn = document.getElementById('submitBtn');
      
      const { score } = checkPasswordStrength(password);
      updateStrengthIndicator(score);
      
      // Check confirm password
      const confirmError = document.getElementById('confirmError');
      const confirmSuccess = document.getElementById('confirmSuccess');
      
      if (confirmPassword && password !== confirmPassword) {
        confirmError.style.display = 'block';
        confirmSuccess.style.display = 'none';
      } else if (confirmPassword && password === confirmPassword) {
        confirmError.style.display = 'none';
        confirmSuccess.style.display = 'block';
      } else {
        confirmError.style.display = 'none';
        confirmSuccess.style.display = 'none';
      }
      
      // Enable submit button only if all requirements are met and passwords match
      submitBtn.disabled = !(score === 5 && password === confirmPassword && confirmPassword);
    }

    // Add event listeners
    document.getElementById('password').addEventListener('input', validateForm);
    document.getElementById('cnf_password').addEventListener('input', validateForm);

    // Form submission
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
      const submitBtn = document.getElementById('submitBtn');
      const btnText = submitBtn.querySelector('.btn-text');
      const btnLoading = submitBtn.querySelector('.btn-loading');

      // Show loading state
      btnText.classList.add('d-none');
      btnLoading.classList.remove('d-none');
      submitBtn.disabled = true;
    });
  </script>

</body>
</html>