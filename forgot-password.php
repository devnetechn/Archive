<?php
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/classes/Auth.php';

// Redirect if already logged in
if (is_logged_in()) {
    header('Location: ' . BASE_URL . current_user_role() . '/dashboard.php');
    exit;
}

$error = '';
$resetLink = '';
$emailSent = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');

        if (empty($email)) {
            $error = 'Please enter your email address.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            $auth = new Auth();
            $token = $auth->generateResetToken($email);

            if ($token) {
                $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $resetLink = $protocol . '://' . $host . BASE_URL . 'reset-password.php?token=' . urlencode($token);
                $emailSent = true;
            } else {
                // Show generic message to prevent email enumeration
                $emailSent = true;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Capstone Archive</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>assets/css/login.css" rel="stylesheet">
    <style>
        .card { border: none; border-radius: 1rem; }
        .card-body { padding: 2.5rem; }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.6rem 1.5rem;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd6 0%, #6a4292 100%);
        }
        .form-control:focus {
            border-color: #764ba2;
            box-shadow: 0 0 0 0.2rem rgba(118, 75, 162, 0.25);
        }
        .reset-link-box {
            background: #f8f9fa;
            border: 1px dashed #dee2e6;
            border-radius: 0.5rem;
            padding: 1rem;
            word-break: break-all;
            font-size: 0.85rem;
        }
    </style>
</head>
<body class="login-page d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <h2 class="text-white fw-bold"><i class="fas fa-archive me-2"></i>Capstone Archive</h2>
                    <p class="text-white-50">Reset your password</p>
                </div>

                <div class="card shadow-lg">
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($emailSent): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-1"></i>
                                If an account with that email exists, a reset link has been generated.
                            </div>

                            <?php if ($resetLink): ?>
                                <p class="small text-muted mb-2">Since there is no email server configured, use the link below to reset your password:</p>
                                <div class="reset-link-box mb-3">
                                    <a href="<?php echo htmlspecialchars($resetLink); ?>">
                                        <?php echo htmlspecialchars($resetLink); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-primary w-100 fw-semibold">
                                <i class="fas fa-arrow-left me-1"></i> Back to Login
                            </a>
                        <?php else: ?>
                            <p class="text-muted small mb-4">Enter your email address and we will generate a password reset link for you.</p>

                            <form method="POST" action="">
                                <?php echo csrf_field(); ?>

                                <div class="mb-4">
                                    <label for="email" class="form-label fw-semibold">Email Address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control" id="email" name="email"
                                               placeholder="Enter your email" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 fw-semibold mb-3">
                                    <i class="fas fa-paper-plane me-1"></i> Send Reset Link
                                </button>
                            </form>

                            <p class="text-center mb-0 small">
                                <a href="<?php echo BASE_URL; ?>login.php" class="text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> Back to Login
                                </a>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
