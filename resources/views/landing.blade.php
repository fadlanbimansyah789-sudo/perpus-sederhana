<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MyApp - Platform Terbaik untuk Anda</title>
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
            transition: all 0.3s;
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
            border: none;
            cursor: pointer;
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
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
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
        #home {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 60px 60px;
            position: relative;
            overflow: hidden;
        }

        #home::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -200px;
            right: -200px;
            animation: float 6s ease-in-out infinite;
        }

        #home::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
            animation: float 8s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .hero-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            max-width: 1200px;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .hero-content h1 {
            font-size: 52px;
            color: white;
            margin-bottom: 20px;
            font-weight: 700;
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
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

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            width: 100%;
            max-width: 500px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: floatImage 3s ease-in-out infinite;
        }

        @keyframes floatImage {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        /* Library Section */
        .library {
            padding: 80px 60px;
            background: #f9fafb;
        }

        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-header h2 {
            font-size: 42px;
            color: #1f2937;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .section-header p {
            font-size: 18px;
            color: #6b7280;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .book-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            cursor: pointer;
        }

        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
        }

        .book-cover {
            width: 100%;
            height: 350px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-cover .book-icon {
            font-size: 80px;
            color: white;
            opacity: 0.9;
        }

        .book-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.95);
            color: #667eea;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .book-info {
            padding: 25px;
        }

        .book-category {
            color: #667eea;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .book-info h3 {
            font-size: 20px;
            color: #1f2937;
            margin-bottom: 8px;
            font-weight: 700;
        }

        .book-author {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 12px;
            font-style: italic;
        }

        .book-description {
            font-size: 14px;
            color: #6b7280;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .book-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
        }

        .stars {
            color: #fbbf24;
            font-size: 14px;
        }

        .rating-text {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        .book-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #f3f4f6;
        }

        .book-pages {
            font-size: 13px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-read {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-read:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        /* About Section */
        #about {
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
            font-size: 42px;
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

        .about-features {
            margin-top: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .about-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .about-feature-item i {
            color: #10b981;
            font-size: 20px;
        }

        .about-feature-item span {
            font-size: 15px;
            color: #1f2937;
            font-weight: 500;
        }

        /* Stats Section */
        .stats {
            padding: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 48px;
            color: white;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .stat-item p {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
        }

        /* CTA Section */
        .cta {
            padding: 80px 60px;
            background: #f9fafb;
            text-align: center;
        }

        .cta h2 {
            font-size: 42px;
            color: #1f2937;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .cta p {
            font-size: 18px;
            color: #6b7280;
            margin-bottom: 30px;
        }

        /* Footer */
        footer {
            background: #1f2937;
            color: white;
            padding: 40px 60px;
            text-align: center;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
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

        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                padding: 15px 30px;
            }

            .nav-center {
                display: none;
            }

            .hero-container,
            .about-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-content h1 {
                font-size: 36px;
            }

            .hero-buttons {
                justify-content: center;
            }

            .books-grid {
                grid-template-columns: 1fr;
            }

            .section-header h2,
            .about-content h2,
            .cta h2 {
                font-size: 32px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav>
    <div class="logo"><i class="fas fa-rocket"></i> MyApp</div>
    <div class="nav-center">
        <a href="#home">Home</a>
        <a href="#library">Library</a>
        <a href="#about">About</a>
    </div>
    <div class="nav-right">
        <a href="/login" class="btn btn-login">Login</a>
        <a href="/signup" class="btn btn-signup">Sign Up</a>
    </div>
</nav>

<!-- HOME / HERO -->
<section id="home">
    <div class="hero-container">
        <div class="hero-content">
            <h1>PlatPerpustakaan Digital untuk Masa Depan</h1>
            <p>MyPerpustakaan adalah solusi modern yang membantu Anda mengelola segala kebutuhan dengan mudah, cepat, dan efisien. Bergabunglah dengan ribuan pengguna yang telah merasakan manfaatnya.</p>
            <div class="hero-buttons">
                <a href="/signup" class="btn-primary">
                    Mulai Sekarang <i class="fas fa-arrow-right"></i>
                </a>
                <a href="#about" class="btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="{{ asset('image/hero.png') }}" alt="Hero Image" onerror="this.src='https://via.placeholder.com/500x400/667eea/ffffff?text=MyApp'">
        </div>
    </div>
</section>

<!-- LIBRARY -->
<section class="library" id="library">
    <div class="section-header">
        <h2>Buku Favorit Kami</h2>
        <p>Koleksi buku pilihan yang wajib Anda baca</p>
    </div>
    <div class="books-grid">
        <!-- Book 1 -->
        <div class="book-card">
            <div class="book-cover" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="book-icon"><i class="fas fa-book"></i></div>
                <span class="book-badge">Bestseller</span>
            </div>
            <div class="book-info">
                <div class="book-category">Fiction</div>
                <h3>The Great Adventure</h3>
                <div class="book-author">by John Smith</div>
                <p class="book-description">Sebuah petualangan epik yang membawa Anda ke dunia fantasi yang menakjubkan.</p>
                <div class="book-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="rating-text">4.5 (1.2k reviews)</span>
                </div>
                <div class="book-footer">
                    <div class="book-pages">
                        <i class="fas fa-file-alt"></i>
                        <span>324 halaman</span>
                    </div>
                    <a href="#" class="btn-read">Baca</a>
                </div>
            </div>
        </div>

        <!-- Book 2 -->
        <div class="book-card">
            <div class="book-cover" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <div class="book-icon"><i class="fas fa-book-open"></i></div>
                <span class="book-badge">Popular</span>
            </div>
            <div class="book-info">
                <div class="book-category">Romance</div>
                <h3>Love in Paris</h3>
                <div class="book-author">by Emma Wilson</div>
                <p class="book-description">Kisah cinta yang indah di kota paling romantis di dunia.</p>
                <div class="book-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="rating-text">5.0 (856 reviews)</span>
                </div>
                <div class="book-footer">
                    <div class="book-pages">
                        <i class="fas fa-file-alt"></i>
                        <span>289 halaman</span>
                    </div>
                    <a href="#" class="btn-read">Baca</a>
                </div>
            </div>
        </div>

        <!-- Book 3 -->
        <div class="book-card">
            <div class="book-cover" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                <div class="book-icon"><i class="fas fa-book-reader"></i></div>
                <span class="book-badge">New</span>
            </div>
            <div class="book-info">
                <div class="book-category">Technology</div>
                <h3>Digital Future</h3>
                <div class="book-author">by Michael Tech</div>
                <p class="book-description">Panduan lengkap tentang teknologi masa depan dan inovasi digital.</p>
                <div class="book-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                    <span class="rating-text">4.0 (543 reviews)</span>
                </div>
                <div class="book-footer">
                    <div class="book-pages">
                        <i class="fas fa-file-alt"></i>
                        <span>412 halaman</span>
                    </div>
                    <a href="#" class="btn-read">Baca</a>
                </div>
            </div>
        </div>

        <!-- Book 4 -->
        <div class="book-card">
            <div class="book-cover" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                <div class="book-icon"><i class="fas fa-book"></i></div>
                <span class="book-badge">Trending</span>
            </div>
            <div class="book-info">
                <div class="book-category">Self-Help</div>
                <h3>Mindful Living</h3>
                <div class="book-author">by Sarah Johnson</div>
                <p class="book-description">Temukan kebahagiaan dan kedamaian dalam kehidupan sehari-hari.</p>
                <div class="book-rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="rating-text">4.7 (2.1k reviews)</span>
                </div>
                <div class="book-footer">
                    <div class="book-pages">
                        <i class="fas fa-file-alt"></i>
                        <span>256 halaman</span>
                    </div>
                    <a href="#" class="btn-read">Baca</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats">
    <div class="stats-grid">
        <div class="stat-item">
            <h3>10K+</h3>
            <p>Pengguna Aktif</p>
        </div>
        <div class="stat-item">
            <h3>50K+</h3>
            <p>Transaksi Selesai</p>
        </div>
        <div class="stat-item">
            <h3>99%</h3>
            <p>Kepuasan Pengguna</p>
        </div>
        <div class="stat-item">
            <h3>24/7</h3>
            <p>Customer Support</p>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about">
    <div class="about-container">
        <div class="about-image">
            <img src="{{ asset('image/about.png') }}" alt="About Image" onerror="this.src='https://via.placeholder.com/500x400/764ba2/ffffff?text=About+MyApp'">
        </div>
        <div class="about-content">
            <h2>Tentang MyApp</h2>
            <p>MyApp adalah platform inovatif yang dirancang untuk memudahkan hidup Anda. Dengan teknologi terkini dan tim yang berpengalaman, kami berkomitmen memberikan layanan terbaik.</p>
            <p>Kami percaya bahwa teknologi harus mudah diakses oleh semua orang. Itulah mengapa kami menciptakan platform yang sederhana namun powerful.</p>
            
            <div class="about-features">
                <div class="about-feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Interface yang user-friendly</span>
                </div>
                <div class="about-feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Keamanan data terjamin</span>
                </div>
                <div class="about-feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Update fitur berkala</span>
                </div>
                <div class="about-feature-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Tim support yang responsif</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta">
    <h2>Siap Memulai?</h2>
    <p>Bergabunglah dengan ribuan pengguna yang telah merasakan kemudahan MyApp</p>
    <a href="/signup" class="btn-primary">
        Daftar Gratis Sekarang <i class="fas fa-arrow-right"></i>
    </a>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-content">
        <div class="footer-links">
            <a href="#home">Home</a>
            <a href="#library">Library</a>
            <a href="#about">About</a>
            <a href="/login">Login</a>
        </div>
        <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
        <p style="opacity: 0.8; margin-top: 10px;">
            <i class="fas fa-map-marker-alt" style="margin-right: 6px;"></i>
            Jl. Perpustakaan No. 1, Kota Anda, Indonesia
        </p>
        <p style="opacity: 0.8; margin-top: 20px;">© 2026 MyApp. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>
