<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        AL-AMANAT ASSOCIATION OF NIGERIA
    </title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        html{
            scroll-behavior:smooth;
        }

        body{
            font-family:'Poppins', sans-serif;
            background:#f5f7fb;
            overflow-x:hidden;
        }

        /* NAVBAR */
        .navbar{
            width:100%;
            padding:18px 8%;
            background:white;
            display:flex;
            justify-content:space-between;
            align-items:center;
            position:fixed;
            top:0;
            z-index:1000;
            box-shadow:0 5px 20px rgba(0,0,0,0.05);
        }

        .logo-area{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .logo-area img{
            width:55px;
            height:55px;
            border-radius:50%;
            object-fit:cover;
        }

        .logo-area h2{
            color:#2f5d50;
            font-size:22px;
        }

        .nav-links{
            display:flex;
            gap:25px;
            align-items:center;
        }

        .nav-links a{
            text-decoration:none;
            color:#333;
            font-weight:500;
            transition:0.3s;
        }

        .nav-links a:hover{
            color:#2f5d50;
        }

        .login-btn{
            background:#2f5d50;
            color:white !important;
            padding:10px 18px;
            border-radius:8px;
        }

        .login-btn:hover{
            background:#244d42;
        }

        /* HERO */
        .hero{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:120px 8% 60px;
            background:linear-gradient(135deg,#0f172a,#2f5d50);
            color:white;
            flex-wrap:wrap;
        }

        .hero-text{
            flex:1;
            min-width:300px;
            animation:fadeInLeft 1s ease;
        }

        .hero-text h1{
            font-size:55px;
            margin-bottom:20px;
            line-height:1.2;
        }

        .hero-text p{
            font-size:18px;
            line-height:1.8;
            margin-bottom:30px;
            color:#dbe4ff;
        }

        .hero-buttons{
            display:flex;
            gap:15px;
            flex-wrap:wrap;
        }

        .hero-buttons a{
            text-decoration:none;
            padding:14px 24px;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .primary-btn{
            background:white;
            color:#2f5d50;
        }

        .primary-btn:hover{
            transform:translateY(-3px);
        }

        .secondary-btn{
            border:2px solid white;
            color:white;
        }

        .secondary-btn:hover{
            background:white;
            color:#2f5d50;
        }

        .hero-image{
            flex:1;
            text-align:center;
            min-width:300px;
            animation:fadeInRight 1s ease;
        }

        .hero-image img{
            width:90%;
            max-width:500px;
        }

        /* FEATURES */
        .section{
            padding:80px 8%;
        }

        .section-title{
            text-align:center;
            margin-bottom:50px;
        }

        .section-title h2{
            font-size:40px;
            color:#2f5d50;
            margin-bottom:10px;
        }

        .section-title p{
            color:#666;
        }

        .features{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
            gap:25px;
        }

        .feature-box{
            background:white;
            padding:30px;
            border-radius:15px;
            text-align:center;
            box-shadow:0 10px 20px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .feature-box:hover{
            transform:translateY(-8px);
        }

        .feature-box i{
            font-size:50px;
            color:#2f5d50;
            margin-bottom:20px;
        }

        .feature-box h3{
            margin-bottom:15px;
            color:#2f5d50;
        }

        .feature-box p{
            color:#666;
            line-height:1.7;
        }

        /* STATS */
        .stats{
            background:#2f5d50;
            color:white;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px;
            text-align:center;
        }

        .stat-box{
            padding:30px;
        }

        .stat-box h2{
            font-size:45px;
            margin-bottom:10px;
        }

        /* FOOTER */
        footer{
            background:#0f172a;
            color:white;
            text-align:center;
            padding:25px;
        }

        footer p{
            margin:5px 0;
        }

        /* ANIMATION */
        @keyframes fadeInLeft{
            from{
                opacity:0;
                transform:translateX(-40px);
            }
            to{
                opacity:1;
                transform:translateX(0);
            }
        }

        @keyframes fadeInRight{
            from{
                opacity:0;
                transform:translateX(40px);
            }
            to{
                opacity:1;
                transform:translateX(0);
            }
        }

        /* MOBILE */
        @media(max-width:768px){

            .navbar{
                flex-direction:column;
                gap:15px;
            }

            .hero{
                text-align:center;
                padding-top:180px;
            }

            .hero-text h1{
                font-size:38px;
            }

            .hero-buttons{
                justify-content:center;
            }

        }

    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo-area">

        <img src="assets/images/logo.png">

        <h2>AL-AMANAT</h2>

    </div>

    <div class="nav-links">

        <a href="#">Home</a>
        <a href="#features">Features</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>

        <a href="login.php" class="login-btn">
            Admin Login
        </a>

    </div>

</div>

<!-- HERO -->
<section class="hero">

    <div class="hero-text">

        <h1>
            AL-AMANAT ASSOCIATION OF NIGERIA
        </h1>

        <p>
            AL-AMANAT ASSOCIATION OF NIGERIA is a trusted and professionally recognized 
            association dedicated to uniting currency exchangers across Nigeria. 
            The association promotes integrity, transparency, compliance, financial inclusion, 
            and secure exchange practices within the foreign exchange industry.
        </p>

        <div class="hero-buttons">

            <a href="login.php" class="primary-btn">
                Get Started
            </a>

            <a href="#features" class="secondary-btn">
                Learn More
            </a>

        </div>

    </div>

    <div class="hero-image">

        <img src="assets/images/hero.png">

    </div>

</section>

<!-- FEATURES -->
<section class="section" id="features">

    <div class="section-title">

        <h2>System Features</h2>

        <p>
            Powerful tools built for efficient membership management
        </p>

    </div>

    <div class="features">

        <div class="feature-box">

            <i class="fa-solid fa-users"></i>

            <h3>Member Management</h3>

            <p>
                Easily register, update, search and manage all association members.
            </p>

        </div>

        <div class="feature-box">

            <i class="fa-solid fa-id-card"></i>

            <h3>ID Card Generation</h3>

            <p>
                Generate professional ID cards with QR code verification system.
            </p>

        </div>

        <div class="feature-box">

            <i class="fa-solid fa-qrcode"></i>

            <h3>QR Verification</h3>

            <p>
                Smart QR code system for fast and secure member verification.
            </p>

        </div>

        <div class="feature-box">

            <i class="fa-solid fa-chart-line"></i>

            <h3>Dashboard Analytics</h3>

            <p>
                Interactive dashboard with member statistics and activity tracking.
            </p>

        </div>

    </div>

</section>

<!-- STATS -->
<section class="stats">

    <div class="stat-box">
        <h2>1000+</h2>
        <p>Registered Members</p>
    </div>

    <div class="stat-box">
        <h2>36</h2>
        <p>States Coverage</p>
    </div>

    <div class="stat-box">
        <h2>100%</h2>
        <p>Secure Records</p>
    </div>

    <div class="stat-box">
        <h2>24/7</h2>
        <p>System Availability</p>
    </div>

</section>

<!-- ABOUT -->
<section class="section" id="about">

    <div class="section-title">

        <h2>About The Association</h2>

        <p>
            AL-AMANAT ASSOCIATION OF NIGERIA is a trusted and professionally recognized 
            association dedicated to uniting currency exchangers across Nigeria. 
            The association promotes integrity, transparency, compliance, financial inclusion, 
            and secure exchange practices within the foreign exchange industry.

        <br><br>
        <p>
            We are committed to building a strong network of licensed and responsible currency exchangers 
            while creating opportunities for collaboration, business growth, capacity development, and
            industry representation.
        </p>
            
        </p>

    </div>

</section>

<!-- FOOTER -->
<footer id="contact">

    <p>
        AL-AMANAT ASSOCIATION OF NIGERIA
    </p>

    <p>
        No. 59 Murtala Muhammad Way, Kano – Nigeria
    </p>

    <p>
        TEL: 08033860620, 08064770003, 08067564450
    </p>

    <br>

    <p>
        © <?php echo date('Y'); ?> All Rights Reserved
    </p>

</footer>

</body>
</html>