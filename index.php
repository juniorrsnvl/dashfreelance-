<!DOCTYPE html>
<html>

<head>

    <title>DashFreelance</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body {
            margin: 0;
            background-color: #000;
            color: white;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: black;
            border-bottom: 1px solid #222;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 30px;
            font-weight: bold;
        }

        .blue {
            color: #2563EB;
        }

        .hero {
            min-height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
            background: radial-gradient(circle at center, #111 0%, #000 70%);
        }

        .hero h1 {
            font-size: 75px;
            font-weight: bold;
            line-height: 1.1;
        }

        .hero p {
            color: #ccc;
            font-size: 20px;
            margin-top: 25px;
            margin-bottom: 40px;
        }

        .btn-custom {
            background-color: white;
            color: black;
            border-radius: 14px;
            padding: 15px 32px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            margin: 10px;
            display: inline-block;
        }

        .btn-custom:hover {
            background-color: #2563EB;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.4);
        }

        .features {
            padding: 100px 40px;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 50px;
            font-weight: bold;
        }

        .line {
            width: 90px;
            height: 4px;
            background-color: #2563EB;
            margin: 15px auto;
            border-radius: 10px;
        }

        .feature-box {
            background-color: #111;
            border: 1px solid #222;
            border-radius: 20px;
            padding: 40px 30px;
            text-align: center;
            height: 100%;
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-8px);
            border-color: #2563EB;
            box-shadow: 0 0 25px rgba(37, 99, 235, 0.2);
        }

        .feature-box h3 {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .feature-icon {
            font-size: 50px;
            color: #2563EB;
        }

        footer {
            text-align: center;
            padding: 35px;
            border-top: 1px solid #222;
            color: #888;
        }

        @media (max-width: 768px) {

            .hero h1 {
                font-size: 45px;
            }

            .hero p {
                font-size: 18px;
            }

            .section-title h2 {
                font-size: 35px;
            }

        }

    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand" href="#">
                Dash<span class="blue">Freelance</span>
            </a>

            <div>

                <a href="login.php" class="btn btn-outline-light me-2">
                    Login
                </a>

                <a href="register.php" class="btn btn-primary">
                    Register
                </a>

            </div>

        </div>

    </nav>

    <section class="hero">

        <div>

            <h1>
                Find Top Freelancers <br>
                <span class="blue">Fast & Easy</span>
            </h1>

            <p>
                DashFreelance connects clients with skilled freelancers
                for digital services and creative work.
            </p>

            <a href="view_gigs.php" class="btn-custom">
                Explore Gigs
            </a>

            <a href="register.php" class="btn-custom">
                Get Started
            </a>

        </div>

    </section>

    <section class="features">

        <div class="container">

            <div class="section-title">

                <h2>
                    Why Choose <span class="blue">DashFreelance?</span>
                </h2>

                <div class="line"></div>

            </div>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="feature-box">

                        <div class="feature-icon">💼</div>

                        <h3 class="blue">Post Services</h3>

                        <p>
                            Freelancers can create gigs and showcase
                            their skills professionally.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="feature-box">

                        <div class="feature-icon">👨‍💻</div>

                        <h3 class="blue">Hire Talent</h3>

                        <p>
                            Clients can browse and hire freelancers
                            easily through the platform.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="feature-box">

                        <div class="feature-icon">🔒</div>

                        <h3 class="blue">Secure Platform</h3>

                        <p>
                            Built with PHP, MySQL and role-based
                            authentication systems.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <footer>

        © 2026 DashFreelance. All Rights Reserved.

    </footer>

</body>

</html>