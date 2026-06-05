<?php
/**
 * Admin Login Page
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/BaseModel.php';
require_once __DIR__ . '/../includes/Security.php';
require_once __DIR__ . '/../includes/Session.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Settings.php';

Session::init();

// Redirect if already logged in
if (Session::isAdmin()) {
    header('Location: /admin/dashboard.php');
    exit;
}

$error = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = Security::sanitize($_POST['email'] ?? '', 'email');
    $password = $_POST['password'] ?? '';
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    // Validate CSRF
    if (!Security::validateToken($csrfToken)) {
        $error = 'Invalid security token. Please refresh the page.';
    } else {
        // Rate limiting
        if (!Security::checkRateLimit($_SERVER['REMOTE_ADDR'], 5, 900)) {
            $error = 'Too many login attempts. Please try again after 15 minutes.';
        } else {
            $userModel = new User();
            $user = $userModel->authenticate($email, $password);
            
            if ($user) {
                // Set session
                Session::set('user_id', $user['id']);
                Session::set('user_name', $user['name']);
                Session::set('user_email', $user['email']);
                Session::set('user_role', $user['role']);
                
                header('Location: /admin/dashboard.php');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}

$settings = new Settings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo Security::xssClean($settings->getSiteName()); ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #c9a227;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1a365d 0%, #2c5282 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
        }
        
        .login-card {
            background: white;
            border-radius: 20px;
            padding: 45px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3);
        }
        
        .login-logo {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #c9a227 0%, #d4af37 100%);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 30px;
            color: white;
        }
        
        .login-title {
            text-align: center;
            margin-bottom: 8px;
            color: var(--primary-color);
            font-weight: 700;
        }
        
        .login-subtitle {
            text-align: center;
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 30px;
        }
        
        .form-control-login {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            transition: all 0.3s ease;
        }
        
        .form-control-login:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(201, 162, 39, 0.1);
        }
        
        .input-group-login {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            z-index: 10;
        }
        
        .input-group-login .form-control-login {
            padding-left: 45px;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #c9a227 0%, #d4af37 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(201, 162, 39, 0.4);
            color: white;
        }
        
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-link a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .back-link a:hover {
            color: white;
        }
        
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            z-index: 10;
            transition: color 0.3s ease;
        }
        
        .password-toggle:hover {
            color: var(--primary-color);
        }
        
        @media (max-width: 480px) {
            .login-card {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-logo">
                <i class="fas fa-balance-scale"></i>
            </div>
            <h3 class="login-title">Admin Login</h3>
            <p class="login-subtitle">Sign in to access the admin panel</p>
            
            <?php if ($error): ?>
            <div class="alert alert-danger" style="border-radius: 10px; font-size: 14px;">
                <i class="fas fa-exclamation-circle me-2"></i><?php echo Security::xssClean($error); ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <?php echo Security::csrfField(); ?>
                
                <div class="mb-3">
                    <label class="form-label" style="font-weight: 500; font-size: 14px;">Email Address</label>
                    <div class="input-group-login">
                        <i class="fas fa-envelope input-icon"></i>
                        <input type="email" name="email" class="form-control-login" placeholder="admin@example.com" required
                               value="<?php echo isset($_POST['email']) ? Security::xssClean($_POST['email']) : ''; ?>">
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="form-label" style="font-weight: 500; font-size: 14px;">Password</label>
                    <div class="input-group-login">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" name="password" id="password" class="form-control-login" placeholder="Enter your password" required>
                        <i class="fas fa-eye password-toggle" id="togglePassword" onclick="togglePassword('password', 'togglePassword')"></i>
                    </div>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In
                </button>
            </form>
        </div>
        
        <div class="back-link">
            <a href="/"><i class="fas fa-arrow-left me-2"></i>Back to Website</a>
        </div>
    </div>
    
    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
