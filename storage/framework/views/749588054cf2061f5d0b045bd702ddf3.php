<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion Employés</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            min-height: 100vh;
            background: url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1469&q=80') no-repeat center center;
            background-size: cover;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(40, 58, 90, 0.7);
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: flex-end;
            padding: 20px 40px;
            position: relative;
            z-index: 2;
        }

        .nav-links {
            display: flex;
            gap: 20px;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 4px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .nav-link.active {
            background-color: #3498db;
        }

        /* Contenu principal */
        .main-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 80px);
            padding: 40px;
        }

        .login-container {
            width: 100%;
            max-width: 500px;
            padding: 40px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .form-container {
            display: none;
        }

        .form-container.active {
            display: block;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #3498db;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .submit-btn:hover {
            background-color: #2980b9;
        }

        .logo h1 {
            color: #2c3e50;
            font-size: 28px;
            margin-bottom: 5px;
        }

        .logo p {
            color: #3498db;
            font-size: 18px;
            font-weight: 500;
        }

        .welcome-text {
            margin: 30px 0;
            color: #7f8c8d;
            font-size: 16px;
        }

        footer {
            text-align: center;
            color: #95a5a6;
            font-size: 14px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ecf0f1;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px 20px;
                justify-content: center;
            }
            
            .login-container {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar avec liens Login/Register -->
    <nav class="navbar">
        <div class="nav-links">
            <a href="<?php echo e(route('login')); ?>" class="nav-link active">Login</a>
            <a href="<?php echo e(route('register')); ?>" class="nav-link">Register</a>
        </div>
    </nav>

    <!-- Contenu principal -->
    <div class="main-content">
        <div class="login-container">
            <div class="logo">
                <h1>Bienvenue sur votre espace</h1>
                <p>Gestion Employés</p>
            </div>

            <p class="welcome-text">Connectez-vous pour accéder à votre tableau de bord.</p>

            

            

            <footer>
                © 2024 - Tous droits réservés
            </footer>
        </div>
    </div>

    
</body>
</html><?php /**PATH C:\xampp\htdocs\gestion_employes\resources\views/welcome.blade.php ENDPATH**/ ?>