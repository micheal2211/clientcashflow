<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MyWebsite - Build Your Future</title>

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <header class="navbar">

        <div class="logo">
            MyWebsite
        </div>

        <nav>

            <a href="{{ route('homepage') }}" class="active">
                Home
            </a>

            <a href="#about">
                About
            </a>

            <a href="#services">
                Services
            </a>

            <a href="#features">
                Features
            </a>

            <a href="#contact">
                Contact
            </a>

        </nav>

        <div class="nav-buttons">

            <a
                href="{{ route('login') }}"
                class="login-btn"
            >
                Login
            </a>

            <a
                href="{{ route('register') }}"
                class="register-btn"
            >
                Register
            </a>

        </div>

    </header>


    <!-- ================= HERO ================= -->

    <main>

        <section class="hero">

            <div class="hero-content">

                <span class="welcome-badge">
                    Welcome to MyWebsite
                </span>

                <h1>
                    Build Your Future
                    <br>
                    With <span>Us</span>
                </h1>

                <p>
                    We provide the best solutions to help you
                    grow your business and achieve your goals.
                    Join us today and experience the difference.
                </p>

                <div class="hero-buttons">

                    <a
                        href="{{ route('register') }}"
                        class="primary-btn"
                    >
                        Get Started
                    </a>

                    <a
                        href="#about"
                        class="secondary-btn"
                    >
                        Learn More
                    </a>

                </div>

            </div>


            <div class="hero-image">

                <img
                    src="{{ asset('images/hero.jpg') }}"
                    alt="Modern workspace"
                >

            </div>

        </section>


        <!-- ================= FEATURES ================= -->

        <section class="features" id="features">

            <div class="feature">

                <div class="feature-icon">
                    🚀
                </div>

                <h3>
                    Fast Performance
                </h3>

                <p>
                    We deliver fast and reliable
                    solutions for your business.
                </p>

            </div>


            <div class="feature">

                <div class="feature-icon">
                    🛡️
                </div>

                <h3>
                    Secure & Reliable
                </h3>

                <p>
                    Your data is safe with us.
                    We use the best security.
                </p>

            </div>


            <div class="feature">

                <div class="feature-icon">
                    👥
                </div>

                <h3>
                    Expert Team
                </h3>

                <p>
                    Our team consists of
                    experienced professionals.
                </p>

            </div>


            <div class="feature">

                <div class="feature-icon">
                    🎧
                </div>

                <h3>
                    24/7 Support
                </h3>

                <p>
                    We're here for you anytime,
                    anywhere you need us.
                </p>

            </div>

        </section>


        <!-- ================= ABOUT ================= -->

        <section class="simple-section" id="about">

            <h2>
                About Us
            </h2>

            <p>
                We help businesses and individuals build
                modern digital solutions that are simple,
                reliable, and easy to use.
            </p>

        </section>


        <!-- ================= SERVICES ================= -->

        <section class="simple-section" id="services">

            <h2>
                Our Services
            </h2>

            <p>
                Web development, business solutions,
                digital products, and technology consulting.
            </p>

        </section>


        <!-- ================= CONTACT ================= -->

        <section class="simple-section" id="contact">

            <h2>
                Contact Us
            </h2>

            <p>
                Have a project in mind? We'd love to hear from you.
            </p>

        </section>

    </main>


    <!-- ================= FOOTER ================= -->

    <footer>

        <p>
            © {{ date('Y') }} MyWebsite. All rights reserved.
        </p>

    </footer>

</body>

</html>