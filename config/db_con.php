<?php
require_once __DIR__ . '/../vendor/autoload.php';
use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
$hostname = $_ENV['DB_HOST'];
$port = $_ENV['DB_PORT'];
$database = $_ENV['DB_NAME'];
$username = $_ENV['DB_USER'];
$password = $_ENV['DB_PASS'];

try {
    $con = new mysqli($hostname, $username, $password, $database, $port);
    $con->query("SET time_zone = '+05:30'");
} catch (mysqli_sql_exception $e) {
    displayDatabaseError($e);
} catch (Exception $e) {
    displayDatabaseError($e);
}

function displayDatabaseError($exception = null)
{
    // Log the actual error for debugging (optional)
    if ($exception) {
        error_log("Database Error: " . $exception->getMessage());
    }

    http_response_code(503); // Service Unavailable
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" href="https://d3ru4ooszdokit.cloudfront.net/img/icon_low.webp?v=2" type="image/x-icon">
        <title>Service Temporarily Unavailable</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(45deg, #190b22, #3b0436) no-repeat center center / cover;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #333;
            }

            .error-container {
                background: #fff0fe;
                border-radius: 20px;
                padding: 40px;
                max-width: 500px;
                width: 90%;
                text-align: center;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
                animation: slideUp 0.6s ease-out;
            }

            @keyframes slideUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .error-icon {
                font-size: 4rem;
                color: #ff6b6b;
                margin-bottom: 20px;
                animation: pulse 2s infinite;
            }

            @keyframes pulse {

                0%,
                100% {
                    transform: scale(1);
                }

                50% {
                    transform: scale(1.1);
                }
            }

            .error-title {
                font-size: 2rem;
                font-weight: 600;
                color: #2c3e50;
                margin-bottom: 15px;
            }

            .error-message {
                font-size: 1.1rem;
                color: #7f8c8d;
                margin-bottom: 30px;
                line-height: 1.6;
            }

            .retry-section {
                margin-top: 30px;
                padding-top: 20px;
                border-top: 1px solid #ecf0f1;
            }

            .retry-btn {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                padding: 12px 30px;
                border-radius: 25px;
                font-size: 1rem;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s ease;
                margin: 0 10px 10px 0;
                display: inline-block;
                text-decoration: none;
            }

            .retry-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            }

            .contact-info {
                margin-top: 20px;
                font-size: 0.9rem;
                color: #95a5a6;
            }

            .status-indicator {
                display: inline-block;
                width: 12px;
                height: 12px;
                background-color: #ff6b6b;
                border-radius: 50%;
                margin-right: 8px;
                animation: blink 1.5s infinite;
            }

            @keyframes blink {

                0%,
                50% {
                    opacity: 1;
                }

                51%,
                100% {
                    opacity: 0.3;
                }
            }

            @media (max-width: 480px) {
                .error-container {
                    padding: 30px 20px;
                    margin: 20px;
                }

                .error-title {
                    font-size: 1.5rem;
                }

                .error-message {
                    font-size: 1rem;
                }
            }
        </style>
    </head>

    <body>
        <div class="error-container">
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>

            <h1 class="error-title">Oops! Something went wrong</h1>

            <p class="error-message">
                <span class="status-indicator"></span>
                We're experiencing some technical difficulties right now. Our team has been notified and is working to resolve this issue.
            </p>

            <div class="retry-section">
                <button class="retry-btn" onclick="window.location.reload()">
                    <i class="fas fa-redo"></i> Try Again
                </button>
            </div>

            <div class="contact-info">
                <p>If this problem persists, please contact our support team.</p>
            </div>
        </div>

        <script>
            // Auto-retry after 30 seconds
            setTimeout(function() {
                const retryBtn = document.querySelector('.retry-btn');
                if (retryBtn) {
                    retryBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Auto-retrying...';
                    setTimeout(function() {
                        window.location.reload();
                    }, 2000);
                }
            }, 30000);
        </script>
    </body>

    </html>
<?php
    exit; // Stop execution completely when there's a database error
}
?>