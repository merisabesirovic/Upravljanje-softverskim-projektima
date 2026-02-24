

    <style>
        /* Reset & Base Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.9);
            padding: 1rem 2rem;
            height:80px;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #4CAF50;
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
            justify-content:center;
            align-items:center;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            cursor: pointer;
            
        }

        .btn-login {
            background: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-login:hover {
            background: white;
            color: black;
        }

        .btn-register {
            background: #4CAF50;
            color: white;
        }

        .btn-register:hover {
            background: #45a049;
        }

        /* Main Content */
        .content {
            min-height: calc(100vh - 120px);
            margin-top: 80px; /* Because of fixed navbar */
            
        }

        /* Footer */
        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: auto;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 2rem;
        }

        .footer-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
        }

        .footer-links a:hover {
            color: #4CAF50;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .nav-links {
                gap: 1rem;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
    @yield('styles')
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <a href="{{ url('/') }}" class="logo">FitPro</a>
        
        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/about') }}">About</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
             @auth
        @if(auth()->user()->hasRole('trainer'))
            <li><a href="{{ route('availability') }}">Dashboard</a></li>
        @endif
        @if(auth()->user()->hasRole('user'))
            <li><a href="{{ route('trainings.index') }}">Dashboard</a></li>
        @endif
        @if(auth()->user()->hasRole('admin'))
            <li><a href="{{ route('users.index') }}">Dashboard</a></li>
        @endif
    @endauth
        </ul>

        <div class="auth-buttons">
            @auth
                <a href="{{ route('register.form') }}" class="btn btn-login">Register</a>
                <form action="{{ route('logout') }}" method="POST" >
                    @csrf
                    <button type="submit" class="btn btn-login">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-login">Login</a>
                <a href="{{ route('register.form') }}" class="btn btn-register">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Main Content -->
    <main class="content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <h3>FitPro</h3>
                <p>Your personal fitness journey starts here</p>
            </div>
            <ul class="footer-links">
                <li><a href="/terms">Terms of Service</a></li>
                <li><a href="/contact">Contact Us</a></li>
            </ul>
            <div class="copyright">
                &copy; 2024 FitPro. All rights reserved.
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>