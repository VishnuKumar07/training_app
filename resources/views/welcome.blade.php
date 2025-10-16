<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e90ff, #00bfff);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            margin: 0;
        }

        .main-content {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            flex-direction: column;
            text-align: center;
        }

        h1 {
            font-size: 3rem;
            font-weight: 700;
        }

        p {
            font-size: 1.2rem;
            margin-top: 10px;
            opacity: 0.9;
        }

        .btn-start {
            margin-top: 20px;
            background-color: #fff;
            color: #007bff;
            font-weight: 600;
            border-radius: 50px;
            padding: 12px 25px;
            border: none;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-start:hover {
            background-color: #007bff;
            color: #fff;
            transform: scale(1.05);
        }

        .btn-group {
            margin-top: 30px;
        }

        footer {
            position: absolute;
            bottom: 15px;
            width: 100%;
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="main-content">
        <h1>🎓 Welcome to Training Platform</h1>
        <p>Manage Courses, Students, and Trainings all in one place.</p>

        <div class="btn-group">
            <a href="/admin/login" class="btn btn-start">Admin Login</a>
        </div>

    </div>

    <footer>
        &copy; {{ date('Y') }} Training Platform. All rights reserved.
    </footer>
</body>

</html>
