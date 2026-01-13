<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Developer Indonesia</title>
    <link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Fira+Code:wght@400;500&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <span class="logo-icon">&lt;/&gt;</span>
                <span class="logo-text">Mahmudi</span>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="#home" class="nav-link active" data-section="home">Home</a>
                </li>
                <li class="nav-item">
                    <a href="#about" class="nav-link" data-section="about">About</a>
                </li>
                <li class="nav-item">
                    <a href="#skills" class="nav-link" data-section="skills">Skills</a>
                </li>
                <li class="nav-item">
                    <a href="#portfolio" class="nav-link" data-section="portfolio">Portfolio</a>
                </li>
                <li class="nav-item">
                    <a href="#education" class="nav-link" data-section="education">Education</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Home Section -->
    <section id="home" class="section home-section">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Halo, Saya Mahmudi</h1>
                <p class="hero-subtitle">Passionate Developer | Full Stack Enthusiast | Laravel & Flutter Expert</p>
                <p class="hero-description">
                    Saya seorang developer otodidak dengan keahlian khusus dalam Laravel dan Flutter.
                    Siap membangun aplikasi web dan mobile yang berkualitas tinggi.
                </p>
                <div class="hero-buttons">
                    <a href="#portfolio" class="btn btn-primary">Lihat Project</a>
                    <a href="#contact" class="btn btn-secondary">Hubungi Saya</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section about-section">
        <div class="container">
            <h2 class="section-title">Tentang Saya</h2>
            <div class="about-content">
                <div class="about-text">
                    <p class="about-description">
                        Saya adalah seorang developer Indonesia yang berdedikasi tinggi dalam mengembangkan solusi software 
                        yang inovatif dan berkualitas. Dengan pengalaman lebih dari beberapa tahun di bidang web dan mobile development, 
                        saya telah menyelesaikan berbagai proyek menarik untuk klien lokal maupun internasional.
                    </p>
                    <p class="about-description">
                        Saya memiliki passion yang tinggi terhadap teknologi terbaru dan terus belajar untuk meningkatkan skill. 
                        Keahlian saya meliputi Laravel untuk backend development dan Flutter untuk mobile development, 
                        yang membuat saya mampu menghadirkan solusi full-stack yang komprehensif.
                    </p>
                    <div class="about-info">
    <div class="info-item">
        <span class="info-label">📧 Email</span>
        <span class="info-value">
            <a href="mailto:mahmudibisnis@gmail.com">
                mahmudibisnis@gmail.com
            </a>
        </span>
    </div>

    <div class="info-item">
        <span class="info-label">📱 Telepon</span>
        <span class="info-value">
            <a href="https://wa.me/6281249082534" target="_blank">
                +62 812-4908-2534
            </a>
        </span>
    </div>

    <div class="info-item">
        <span class="info-label">📍 Desa Selokerto, RT01 RW01, Kec. Sempor, kab. kebumen</span>
        <span class="info-value">
            <a href="https://maps.app.goo.gl/Vc8o9eo5Kq5frvLk9" target="_blank">
                Indonesia
            </a>
        </span>
    </div>

    <div class="info-item">
        <span class="info-label">⚙️ Status</span>
        <span class="info-value">Aktif &amp; Tersedia</span>
    </div>
</div>
                </div>
                <div class="about-image">
                    <img src="{{ asset('assets/img/profile.jpeg') }}" alt="Profile Picture" class="profile-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Skills Section -->
    <section id="skills" class="section skills-section">
        <div class="container">
            <h2 class="section-title">Skills & Expertise</h2>
            <div class="skills-grid">
                <!-- Backend Skills -->
                <div class="skill-category">
                    <h3 class="skill-category-title">Backend Development</h3>
                    <div class="skill-items">
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Laravel</span>
                                <span class="skill-percent">95%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 95%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">PHP</span>
                                <span class="skill-percent">90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">MySQL</span>
                                <span class="skill-percent">85%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Skills -->
                <div class="skill-category">
                    <h3 class="skill-category-title">Mobile Development</h3>
                    <div class="skill-items">
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Flutter</span>
                                <span class="skill-percent">90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Dart</span>
                                <span class="skill-percent">88%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 88%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Firebase</span>
                                <span class="skill-percent">80%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Frontend Skills -->
                <div class="skill-category">
                    <h3 class="skill-category-title">Frontend Development</h3>
                    <div class="skill-items">
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">HTML/CSS</span>
                                <span class="skill-percent">92%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 92%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">JavaScript</span>
                                <span class="skill-percent">85%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 85%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Vue.js / React</span>
                                <span class="skill-percent">80%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 80%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tools & Others -->
                <div class="skill-category">
                    <h3 class="skill-category-title">Tools & Others</h3>
                    <div class="skill-items">
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Git / GitHub</span>
                                <span class="skill-percent">90%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 90%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">REST API</span>
                                <span class="skill-percent">88%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 88%"></div>
                            </div>
                        </div>
                        <div class="skill-item">
                            <div class="skill-header">
                                <span class="skill-name">Docker</span>
                                <span class="skill-percent">75%</span>
                            </div>
                            <div class="skill-bar">
                                <div class="skill-progress" style="width: 75%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="section portfolio-section">
        <div class="container">
            <h2 class="section-title">Portfolio Proyek</h2>
            <div class="portfolio-grid">
                <!-- Project 1 -->
                <div class="portfolio-card">
                    <div class="project-image">
                        <div class="project-placeholder">
                            <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                                <rect width="300" height="200" fill="currentColor" opacity="0.1"/>
                                <text x="150" y="100" text-anchor="middle" dy=".3em" fill="currentColor" font-size="18" font-weight="bold">Web Application</text>
                            </svg>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">E-Commerce Platform</h3>
                        <p class="project-description">
                            Platform e-commerce lengkap dengan fitur shopping cart, payment gateway, dan inventory management 
                            menggunakan Laravel dan MySQL.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Laravel</span>
                            <span class="tag">MySQL</span>
                            <span class="tag">Bootstrap</span>
                        </div>
                        <a href="#" class="project-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="portfolio-card">
                    <div class="project-image">
                        <div class="project-placeholder">
                            <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                                <rect width="300" height="200" fill="currentColor" opacity="0.1"/>
                                <text x="150" y="100" text-anchor="middle" dy=".3em" fill="currentColor" font-size="18" font-weight="bold">Mobile App</text>
                            </svg>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Fitness Tracking App</h3>
                        <p class="project-description">
                            Aplikasi fitness untuk tracking workout, calorie counter, dan progress monitoring 
                            dibangun dengan Flutter dan Firebase backend.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Flutter</span>
                            <span class="tag">Dart</span>
                            <span class="tag">Firebase</span>
                        </div>
                        <a href="#" class="project-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="portfolio-card">
                    <div class="project-image">
                        <div class="project-placeholder">
                            <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                                <rect width="300" height="200" fill="currentColor" opacity="0.1"/>
                                <text x="150" y="100" text-anchor="middle" dy=".3em" fill="currentColor" font-size="18" font-weight="bold">Web App</text>
                            </svg>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Content Management System</h3>
                        <p class="project-description">
                            CMS profesional dengan dukungan multi-user, role-based access, dan media management 
                            untuk blog dan website perusahaan.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Laravel</span>
                            <span class="tag">Vue.js</span>
                            <span class="tag">PostgreSQL</span>
                        </div>
                        <a href="#" class="project-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Project 4 -->
                <div class="portfolio-card">
                    <div class="project-image">
                        <div class="project-placeholder">
                            <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                                <rect width="300" height="200" fill="currentColor" opacity="0.1"/>
                                <text x="150" y="100" text-anchor="middle" dy=".3em" fill="currentColor" font-size="18" font-weight="bold">Dashboard</text>
                            </svg>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Analytics Dashboard</h3>
                        <p class="project-description">
                            Dashboard analytics real-time dengan visualisasi data menggunakan chart dan grafik 
                            untuk monitoring performa bisnis.
                        </p>
                        <div class="project-tags">
                            <span class="tag">React</span>
                            <span class="tag">JavaScript</span>
                            <span class="tag">Chart.js</span>
                        </div>
                        <a href="#" class="project-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Project 5 -->
                <div class="portfolio-card">
                    <div class="project-image">
                        <div class="project-placeholder">
                            <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                                <rect width="300" height="200" fill="currentColor" opacity="0.1"/>
                                <text x="150" y="100" text-anchor="middle" dy=".3em" fill="currentColor" font-size="18" font-weight="bold">Social App</text>
                            </svg>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Social Media App</h3>
                        <p class="project-description">
                            Aplikasi media sosial dengan fitur posting, commenting, liking, dan real-time messaging 
                            menggunakan Flutter dan Node.js.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Flutter</span>
                            <span class="tag">Node.js</span>
                            <span class="tag">MongoDB</span>
                        </div>
                        <a href="#" class="project-link">Lihat Detail →</a>
                    </div>
                </div>

                <!-- Project 6 -->
                <div class="portfolio-card">
                    <div class="project-image">
                        <div class="project-placeholder">
                            <svg viewBox="0 0 300 200" xmlns="http://www.w3.org/2000/svg">
                                <rect width="300" height="200" fill="currentColor" opacity="0.1"/>
                                <text x="150" y="100" text-anchor="middle" dy=".3em" fill="currentColor" font-size="18" font-weight="bold">Booking System</text>
                            </svg>
                        </div>
                    </div>
                    <div class="project-content">
                        <h3 class="project-title">Reservation System</h3>
                        <p class="project-description">
                            Sistem reservasi hotel dan restoran dengan automated email notification dan 
                            payment integration untuk kemudahan pelanggan.
                        </p>
                        <div class="project-tags">
                            <span class="tag">Laravel</span>
                            <span class="tag">MySQL</span>
                            <span class="tag">Stripe</span>
                        </div>
                        <a href="#" class="project-link">Lihat Detail →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Education Section -->
    <section id="education" class="section education-section">
        <div class="container">
            <h2 class="section-title">Pendidikan & Pembelajaran</h2>
            <div class="education-content">
                <div class="education-grid">
                    <!-- Programming Languages -->
                    <div class="education-card">
                        <h3 class="education-title">Bahasa Pemrograman</h3>
                        <div class="language-list">
                            <div class="language-item">
                                <span class="language-name">PHP</span>
                                <span class="language-level">Expert</span>
                            </div>
                            <div class="language-item">
                                <span class="language-name">JavaScript</span>
                                <span class="language-level">Advanced</span>
                            </div>
                            <div class="language-item">
                                <span class="language-name">Dart</span>
                                <span class="language-level">Advanced</span>
                            </div>
                            <div class="language-item">
                                <span class="language-name">SQL</span>
                                <span class="language-level">Expert</span>
                            </div>
                            <div class="language-item">
                                <span class="language-name">HTML/CSS</span>
                                <span class="language-level">Expert</span>
                            </div>
                            <div class="language-item">
                                <span class="language-name">Python</span>
                                <span class="language-level">Intermediate</span>
                            </div>
                        </div>
                    </div>

                    <!-- Frameworks & Libraries -->
                    <div class="education-card">
                        <h3 class="education-title">Frameworks & Libraries</h3>
                        <div class="framework-list">
                            <div class="framework-item">
                                <span class="framework-name">Laravel</span>
                                <span class="framework-level">Expert</span>
                            </div>
                            <div class="framework-item">
                                <span class="framework-name">Flutter</span>
                                <span class="framework-level">Advanced</span>
                            </div>
                            <div class="framework-item">
                                <span class="framework-name">Vue.js</span>
                                <span class="framework-level">Advanced</span>
                            </div>
                            <div class="framework-item">
                                <span class="framework-name">React</span>
                                <span class="framework-level">Intermediate</span>
                            </div>
                            <div class="framework-item">
                                <span class="framework-name">Bootstrap</span>
                                <span class="framework-level">Expert</span>
                            </div>
                            <div class="framework-item">
                                <span class="framework-name">Node.js</span>
                                <span class="framework-level">Advanced</span>
                            </div>
                        </div>
                    </div>

                    <!-- Databases -->
                    <div class="education-card">
                        <h3 class="education-title">Databases</h3>
                        <div class="database-list">
                            <div class="database-item">
                                <span class="database-name">MySQL</span>
                                <span class="database-level">Expert</span>
                            </div>
                            <div class="database-item">
                                <span class="database-name">PostgreSQL</span>
                                <span class="database-level">Advanced</span>
                            </div>
                            <div class="database-item">
                                <span class="database-name">MongoDB</span>
                                <span class="database-level">Intermediate</span>
                            </div>
                            <div class="database-item">
                                <span class="database-name">Firebase</span>
                                <span class="database-level">Advanced</span>
                            </div>
                            <div class="database-item">
                                <span class="database-name">Redis</span>
                                <span class="database-level">Intermediate</span>
                            </div>
                            <div class="database-item">
                                <span class="database-name">SQLite</span>
                                <span class="database-level">Intermediate</span>
                            </div>
                        </div>
                    </div>

                    <!-- Certifications -->
                    <div class="education-card">
                        <h3 class="education-title">Sertifikasi & Kursus</h3>
                        <div class="certification-list">
                            <div class="certification-item">
                                <span class="cert-icon">✓</span>
                                <div>
                                    <span class="cert-name">Laravel Development Certified</span>
                                    <span class="cert-year">2023</span>
                                </div>
                            </div>
                            <div class="certification-item">
                                <span class="cert-icon">✓</span>
                                <div>
                                    <span class="cert-name">Flutter App Development</span>
                                    <span class="cert-year">2023</span>
                                </div>
                            </div>
                            <div class="certification-item">
                                <span class="cert-icon">✓</span>
                                <div>
                                    <span class="cert-name">Full Stack Web Development</span>
                                    <span class="cert-year">2022</span>
                                </div>
                            </div>
                            <div class="certification-item">
                                <span class="cert-icon">✓</span>
                                <div>
                                    <span class="cert-name">API Design & Development</span>
                                    <span class="cert-year">2022</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact/Footer Section -->
    <section id="contact" class="section contact-section">
        <div class="container">
            <h2 class="section-title">Hubungi Saya</h2>
            <div class="contact-content">
                <p class="contact-description">
                    Tertarik untuk berkolaborasi atau memiliki pertanyaan? Hubungi saya melalui salah satu channel di bawah.
                </p>
                <div class="contact-links">
    <!-- Email -->
    <a href="mailto:mahmudibisnis@gmail.com" class="contact-link">
        <span class="contact-icon">📧</span>
        <span>Email</span>
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/6281249082534" class="contact-link" target="_blank">
        <span class="contact-icon">📱</span>
        <span>WhatsApp</span>
    </a>

    <!-- LinkedIn -->
    <a href="https://www.linkedin.com/in/mahmudi-mudi" class="contact-link" target="_blank">
        <span class="contact-icon">💼</span>
        <span>LinkedIn</span>
    </a>

    <!-- GitHub -->
    <a href="https://github.com/Mudi1803" class="contact-link" target="_blank">
        <span class="contact-icon">🐙</span>
        <span>GitHub</span>
    </a>
</div>

            </div>
            <footer class="footer">
                <p>&copy; 2026 Portfolio. All rights reserved. | Designed with ❤️ by Mahmudi</p>
            </footer>
        </div>
    </section>

    <script src="{{ asset('js/portfolio.js') }}"></script>
</body>
</html>
