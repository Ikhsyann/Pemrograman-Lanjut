<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ayam Geprek Balikpapan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #631d16 0%, #3d0f0b 50%, #2d0a07 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        /* Fire Background Overlay */
        body::after {
            content: '';
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 250px;
            background-image: url('/week9/praktikum/fire.png');
            background-repeat: repeat-x;
            background-position: bottom center;
            background-size: auto 200%;
            pointer-events: none;
            z-index: 1;
            opacity: 0.6;
        }

        .login-container {
            position: relative;
            z-index: 2;
            background: rgba(99, 29, 22, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 2px solid #8b2e24;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            padding: 50px 40px;
            width: 100%;
            max-width: 450px;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .login-header h1 {
            color: #ffffff;
            font-size: 32px;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(196, 69, 54, 0.3);
        }

        .login-header p {
            color: #ffd4cc;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            color: #cfe2ff;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 14px 15px;
            background: rgba(45, 10, 7, 0.6);
            border: 2px solid #8b2e24;
            border-radius: 10px;
            color: #ffffff;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #c44536;
            background: rgba(45, 10, 7, 0.8);
            box-shadow: 0 0 15px rgba(196, 69, 54, 0.3);
        }

        .form-control::placeholder {
            color: #c44536;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #9e3a2e, #631d16);
            border: 2px solid #c44536;
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #ba4738, #9e3a2e);
            box-shadow: 0 5px 20px rgba(99, 29, 22, 0.4);
            transform: translateY(-2px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.5);
            color: #ff6b7a;
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid rgba(40, 167, 69, 0.5);
            color: #7dff8f;
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #8b2e24;
        }

        .login-footer p {
            color: #ffd4cc;
            font-size: 14px;
        }

        .test-credentials {
            margin-top: 30px;
            padding: 20px;
            background: rgba(45, 10, 7, 0.5);
            border-radius: 10px;
            border: 1px solid #8b2e24;
        }

        .test-credentials h3 {
            color: #ffffff;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
        }

        .test-credentials .cred-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            color: #ffd4cc;
            font-size: 13px;
            border-bottom: 1px solid rgba(139, 46, 36, 0.3);
        }

        .test-credentials .cred-item:last-child {
            border-bottom: none;
        }

        .test-credentials .cred-item .role {
            font-weight: 600;
            color: #c44536;
        }

        .test-credentials .cred-item .creds {
            color: #ffffff;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                padding: 40px 25px;
            }

            .login-header h1 {
                font-size: 26px;
            }
            
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Ayam Geprek Balikpapan</h1>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        <?php
        require_once __DIR__ . '/../../app/Session/SessionManager.php';
        SessionManager::start();
        
        // Display flash messages
        if (SessionManager::hasFlash('error')): ?>
            <div class="alert alert-error">
                <?= SessionManager::getFlash('error') ?>
            </div>
        <?php endif; ?>

        <?php if (SessionManager::hasFlash('success')): ?>
            <div class="alert alert-success">
                <?= SessionManager::getFlash('success') ?>
            </div>
        <?php endif; ?>

        <form action="/week9/praktikum/index.php?page=login" method="POST" autocomplete="off">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        class="form-control" 
                        id="username" 
                        name="username" 
                        placeholder="Masukkan username"
                        value="<?= SessionManager::getFlash('old_username', '') ?>"
                        required 
                        autofocus
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input 
                        type="password" 
                        class="form-control" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password"
                        required
                    >
                </div>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="login-footer">
            <p>&copy; 2024 Ayam Geprek Balikpapan </p>
        </div>
    </div>
</body>
</html>
