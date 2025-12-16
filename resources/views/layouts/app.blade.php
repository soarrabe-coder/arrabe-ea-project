<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIS - Northfield Polytechnic College</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #87CEEB, #00008B); /* Sky blue to deep blue gradient */
            min-height: 100vh;
            color: white;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }
        .form-label {
            color: white;
            font-weight: bold;
        }
        .form-control {
            background: white;
            border: 2px solid #fff;
            border-radius: 8px;
        }
        .btn-submit {
            background-color: #28a745;
            border: none;
            padding: 12px 40px;
            font-size: 1.2rem;
            border-radius: 8px;
        }
        .btn-submit:hover {
            background-color: #218838;
        }
        .error-message {
            color: #ff0000;
            font-size: 0.9rem;
        }
        .required {
            color: red;
        }
        .navbar {
            background-color: rgba(0, 0, 0, 0.3) !important;
        }
        .nav-link {
            color: white !important;
            font-weight: bold;
        }
        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="{{ auth()->check() ? route('dashboard') : '/' }}">
                SIS - Northfield Polytechnic College
            </a>
            <div class="ms-auto">
                <ul class="navbar-nav">
                    @guest
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('students.index') }}">Students</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('programs.index') }}">Programs</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('enrollments.index') }}">Enrollments</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('courses.index') }}">Courses</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('grades.index') }}">Grades</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>