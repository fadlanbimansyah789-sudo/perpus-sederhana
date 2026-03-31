<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>About | MyApp</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Navbar */
        nav {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 18px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
        }

        .logo {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-center {
            display: flex;
            gap: 35px;
        }

        .nav-center a {
            color: #1f2937;
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s;
            position: relative;
        }

        .nav-center a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s;
        }

        .nav-center a:hover:after {
            width: 100%;
        }

        .nav-right {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-login {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-login:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
        }

        .btn-signup {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        /* Hero Section */
        .hero {
            padding: 120px 60px 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .hero p {
            font-size: 18px;
            opacity: 0.9;
        }

        /* About Content */
        .about-section {
            padding: 80px 60px;
            background: white;
        }

        .about-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            max-width: 1200px;
            margin: 0 auto;
            align-items: center;
        }

        .about-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        .about-content h2 {
            font-size: 36px;
            color: #1f2937;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .about-content p {
            font-size: 16px;
            color: #6b7280;
            line-height: 1.8;
            margin-bottom: 15px;
        }

        /* Values Section */
        .values {
            padding: 80px 60px;
            background: #f9fafb;
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header h2 {
            font-size: 36px;
            color: #1f2937;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .value-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
        }

        .value-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 20px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .value-card h3 {
            font-size: 20px;
            color: #1f2937;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .value-card p {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
        }

        /* Team Section */
        .team {
            padding: 80px 60px;
            background: white;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .team-card {
            background: #f9fafb;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            transition: all 0.3s;
        }

        .team-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .team-avatar {
            width: 100px;
            height: 100px;
            margin: 0 auto 15px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: 600;
        }

        .team-card h3 {
            font-size: 20px;
            color: #1f2937;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .team-card p {
            font-size: 14px;
            color: #667eea;
            font-weight: 500;
        }

        /* CTA */
        .cta {
            padding: 80px 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-size: 36px;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .cta p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .btn-primary {
            background: white;
            color: #667eea;
            padding: 14px 32px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Footer */
        footer {
            background: #1f2937;
            color: white;
            padding: 40px 60px;
            text-align: center;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 20px;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                padding: 15px 30px;
            }

            .nav-center {
                display: none;
            }

            .about-container {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="logo"><i class="fas fa-rocket"></i> MyApp</div>
    <div class="nav-center">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/#features">Features</a>
    </div>
    <div class="nav-right">
        <a href="/login" class="btn btn-login">Login</a>
        <a href="/signup" class="btn btn-signup">Sign Up</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <h1>Tentang MyApp</h1>
    <p>Mengenal lebih dekat platform yang mengubah cara Anda bekerja</p>
</section>

<!-- ABOUT CONTENT -->
<section class="about-section">
    <div class="about-container">
        <div class="about-image">
            <img src="{{ asset('image/about.png') }}" alt="About Image" onerror="this.src='https://via.placeholder.com/500x400/764ba2/ffffff?text=About+MyApp'">
        </div>
        <div class="about-content">
            <h2>Siapa Kami?</h2>
            <p>MyApp adalah platform inovatif yang lahir dari visi untuk membuat teknologi lebih mudah diakses oleh semua orang. Kami percaya bahwa setiap orang berhak mendapatkan tools yang powerful namun mudah digunakan.</p>
            <p>Dengan tim yang berpengalaman dan passionate, kami terus berinovasi untuk memberikan solusi terbaik bagi pengguna kami. Kepuasan dan kesuksesan Anda adalah prioritas utama kami.</p>
            <p>Sejak diluncurkan, MyApp telah membantu ribuan pengguna dalam mengelola pekerjaan mereka dengan lebih efisien dan produktif.</p>
        </div>
    </div>
</section>

<!-- VALUES -->
<section class="values">
    <div class="section-header">
        <h2>Nilai-Nilai Kami</h2>
    </div>
    <div class="values-grid">
        <div class="value-card">
            <div class="value-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <h3>Inovasi</h3>
            <p>Kami selalu mencari cara baru untuk meningkatkan pengalaman pengguna</p>
        </div>
        <div class="value-card">
            <div class="value-icon">
                <i class="fas fa-heart"></i>
            </div>
            <h3>Kepedulian</h3>
            <p>Kami peduli dengan setiap feedback dan kebutuhan pengguna kami</p>
        </div>
        <div class="value-card">
            <div class="value-icon">
                <i class="fas fa-star"></i>
            </div>
            <h3>Kualitas</h3>
            <p>Kami berkomitmen memberikan layanan berkualitas tinggi</p>
        </div>
        <div class="value-card">
            <div class="value-icon">
                <i class="fas fa-handshake"></i>
            </div>
            <h3>Integritas</h3>
            <p>Kami menjunjung tinggi kejujuran dan transparansi</p>
        </div>
    </div>
</section>

<!-- TEAM -->
<section class="team">
    <div class="section-header">
        <h2>Tim Kami</h2>
    </div>
    <div class="team-grid">
        <div class="team-card">
            <div class="team-avatar">JD</div>
            <h3>John Doe</h3>
            <p>CEO & Founder</p>
        </div>
        <div class="team-card">
            <div class="team-avatar">JS</div>
            <h3>Jane Smith</h3>
            <p>CTO</p>
        </div>
        <div class="team-card">
            <div class="team-avatar">MJ</div>
            <h3>Mike Johnson</h3>
            <p>Lead Developer</p>
        </div>
        <div class="team-card">
            <div class="team-avatar">SB</div>
            <h3>Sarah Brown</h3>
            <p>Product Manager</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <h2>Siap Bergabung dengan Kami?</h2>
    <p>Mari bersama-sama menciptakan pengalaman yang luar biasa</p>
    <a href="/" class="btn-primary">
        Kembali ke Home <i class="fas fa-arrow-right"></i>
    </a>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-links">
        <a href="/">Home</a>
        <a href="/about">About</a>
        <a href="/#features">Features</a>
        <a href="/login">Login</a>
    </div>
    <p style="opacity: 0.8;">© 2026 MyApp. All Rights Reserved.</p>
</footer>

</body>
</html>
