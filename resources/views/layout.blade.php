<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to bottom right, #f6f0fa, #ece4f9);
            font-family: 'Poppins', sans-serif;
            color: #4b3b63;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .navbar {
            background: linear-gradient(90deg, #b694f6, #a281f0);
            box-shadow: 0 4px 10px rgba(150, 120, 200, 0.2);
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #fff !important;
        }

        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding-top: 40px;
            padding-bottom: 40px;
        }

        .content-box {
            width: 100%;
            max-width: 800px;
            background-color: #ffffffcc;
            border-radius: 1.25rem;
            box-shadow: 0 6px 18px rgba(176, 144, 220, 0.15);
            padding: 30px 40px;
        }

        .btn-primary {
            background-color: #9b7bf3;
            border-color: #9b7bf3;
        }

        .btn-primary:hover {
            background-color: #8a68f1;
            border-color: #8a68f1;
        }

        .btn-secondary {
            background-color: #d6c7f7;
            border-color: #d6c7f7;
            color: #4b3b63;
        }

        .btn-secondary:hover {
            background-color: #c5b4f3;
            border-color: #c5b4f3;
            color: #fff;
        }

        .alert-success {
            background-color: #e3d7fb;
            border: 1px solid #cbbaf9;
            color: #4b3b63;
            border-radius: 10px;
        }

        h1, h3 {
            color: #4b3b63;
            font-weight: 600;
        }

        footer {
            text-align: center;
            padding: 15px;
            color: #6b5d86;
            font-size: 0.9rem;
            background-color: transparent;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="{{ route('posts.index') }}">💜 My Blog</a>
            <div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="content-box">
            @if (session('success'))
                <div class="alert alert-success mt-2">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <footer>
        &copy; {{ date('Y') }} My Blog | Suico 💜 
</body>
</html>
