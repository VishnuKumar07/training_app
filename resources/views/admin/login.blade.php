<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Training Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        body {
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background-color: #ffffff;
            color: #333;
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            width: 400px;
            text-align: center;
        }

        .login-card h2 {
            margin-bottom: 25px;
            font-weight: 700;
            color: #2575fc;
        }

        .form-control {
            margin-bottom: 20px;
            padding: 12px 15px;
            border-radius: 50px;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37, 117, 252, 0.3);
            outline: none;
        }


        .btn-login {
            width: 100%;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            border: none;
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            color: #fff;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: linear-gradient(90deg, #2575fc, #6a11cb);
            transform: scale(1.05);
        }

        .alert-danger {
            background-color: #ffe5e5;
            color: #d32f2f;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }


        a {
            text-decoration: none;
            color: #2575fc;
            transition: 0.3s;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <h2>Admin Login</h2>

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}"
                required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <p class="mt-3">
            <a href="/">Back to Home</a>
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif
    </div>
</body>

</html>
