<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grow with the Flow</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            font-family: 'Arial', sans-serif;
        }
        .container {
            text-align: center;
            background-color: rgba(0,0,0,0.6);
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        p {
            font-size: 1.2rem;
            margin-bottom: 40px;
        }
        .btn-custom {
            width: 170px;
            margin: 10px;
            font-weight: bold;
            border-radius: 50px;
            padding: 10px 20px;
        }
        .btn-register { background-color: #28a745; border: none; }
        .btn-register:hover { background-color: #218838; }
        .btn-login { background-color: #ffc107; border: none; color: #000; }
        .btn-login:hover { background-color: #e0a800; }

        /* Admin buttons different color */
        .btn-admin { background-color: #ff512f; border: none; }
        .btn-admin:hover { background-color: #e03e1a; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Grow with the Flow</h1>
        <p>Choose your career path and start learning with peers !</p>
        
        <h3>👩‍🎓 User Section</h3>
        <a href="register.php" class="btn btn-custom btn-register">User Register</a>
        <a href="login.php" class="btn btn-custom btn-login">User Login</a>

        <hr style="margin:30px 0; border-color: #fff;">

        <h3>🛠️ Admin Section</h3>
        <a href="admin_register.php" class="btn btn-custom btn-admin">Admin Register</a>
        <a href="admin_login.php" class="btn btn-custom btn-admin">Admin Login</a>
    </div>

    <!-- Bootstrap JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>