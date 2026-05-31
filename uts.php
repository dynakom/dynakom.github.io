<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Mahasiswa | Dina Amalina</title>
    
    <!-- Meta Tags for SEO -->
    <meta name="description" content="Biodata Mahasiswa Universitas Hamzanwadi - Dina Amalina">
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0a58ca;
            --primary-light: #e7f1ff;
            --secondary: #6c757d;
            --white: #ffffff;
            --bg-body: #f0f4f8;
            --glass: rgba(255, 255, 255, 0.85);
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: #333;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* --- Animations --- */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        /* --- Login Component --- */
        #login {
            width: 100%;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, var(--primary), #5aa7ff, #ffffff);
            background-size: 200% 200%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .container-login {
            background: var(--glass);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            width: 420px;
            max-width: 90%;
            padding: 40px;
            border-radius: 24px;
            text-align: center;
            box-shadow: var(--shadow);
            border: 1px solid rgba(255, 255, 255, 0.3);
            animation: fadeIn 0.8s ease-out;
        }

        .logo-login {
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
            filter: drop-shadow(0 5px 15px rgba(13, 110, 253, 0.2));
        }

        .container-login h1 {
            font-size: 24px;
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .container-login p {
            margin-top: 10px;
            color: var(--secondary);
            font-size: 15px;
        }

        .input-group {
            margin-top: 25px;
            text-align: left;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 15px;
        }

        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
        }

        input {
            width: 100%;
            padding: 14px 14px 14px 45px;
            border-radius: 12px;
            border: 2px solid transparent;
            background: #f8f9fa;
            font-size: 15px;
            transition: var(--transition);
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            border: none;
            border-radius: 12px;
            background: var(--primary);
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
        }

        .btn-login:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.4);
        }

        .signup-text {
            margin-top: 20px;
            font-size: 14px;
            color: var(--secondary);
        }

        .signup-text a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        /* --- Biodata Section --- */
        #biodata {
            display: none;
            padding: 40px 20px;
            background: var(--bg-body);
            min-height: 100vh;
            animation: fadeIn 0.5s ease-out;
        }

        .kertas {
            width: 100%;
            max-width: 1200px;
            margin: auto;
            display: flex;
            background: white;
            border-radius: 30px;
            box-shadow: var(--shadow);
            overflow: hidden;
            position: relative;
        }

        /* --- Left Side (Profile) --- */
        .kiri {
            width: 32%;
            background: var(--primary);
            color: white;
            padding: 50px 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .foto-container {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            border: 8px solid rgba(255, 255, 255, 0.2);
            padding: 5px;
            margin-bottom: 30px;
        }

        .foto {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
        }

        .nama-wrapper {
            text-align: center;
            margin-bottom: 40px;
        }

        .nama-wrapper h2 {
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .nama-wrapper p {
            opacity: 0.9;
            font-size: 16px;
        }

        .sidebar-item {
            width: 100%;
            margin-bottom: 30px;
        }

        .sidebar-title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-content {
            font-size: 15px;
            line-height: 1.8;
        }

        .sidebar-content i {
            width: 25px;
            margin-right: 10px;
        }

        .social-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 10px;
        }

        .social-links a {
            color: white;
            font-size: 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: var(--transition);
        }

        .social-links a i {
            font-size: 18px;
            width: 25px;
            text-align: center;
        }

        .social-links a:hover {
            transform: translateX(5px);
            opacity: 0.8;
        }

        /* --- Right Side (Details) --- */
        .kanan {
            width: 68%;
            padding: 50px 60px;
            background: white;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 22px;
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 25px;
            position: relative;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 2px;
            background: var(--primary-light);
        }

        .about-text {
            color: #555;
            line-height: 1.8;
            font-size: 16px;
            margin-bottom: 40px;
            text-align: justify;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 40px;
        }

        .data-item {
            background: var(--primary-light);
            padding: 15px 20px;
            border-radius: 12px;
            border-left: 4px solid var(--primary);
        }

        .data-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary);
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .data-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        /* --- NEW Skills Section Style --- */
        .skill-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .skill-card {
            background: #fff;
            padding: 20px;
            border-radius: 18px;
            border: 1px solid #eee;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            gap: 12px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }

        .skill-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 12px 20px rgba(13, 110, 253, 0.08);
        }

        .skill-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary);
            opacity: 0.1;
            transition: var(--transition);
        }

        .skill-card:hover::before {
            opacity: 1;
        }

        .skill-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .skill-name {
            font-weight: 700;
            font-size: 15px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .skill-name i {
            color: var(--primary);
            font-size: 18px;
        }

        .skill-perc {
            background: var(--primary-light);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 800;
        }

        .skill-progress-wrap {
            height: 6px;
            background: #f0f0f0;
            border-radius: 10px;
            width: 100%;
            position: relative;
        }

        .skill-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), #5aa7ff);
            border-radius: 10px;
            width: 0; /* Animated */
            transition: width 1.5s cubic-bezier(0.17, 0.67, 0.83, 0.67);
            position: relative;
        }

        .skill-progress-bar::after {
            content: '';
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 10px;
            height: 10px;
            background: white;
            border: 2px solid var(--primary);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.5);
        }

        .motto-card {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 30px;
            border-radius: 20px;
            text-align: center;
            font-style: italic;
            font-size: 18px;
            margin-bottom: 40px;
            box-shadow: 0 10px 20px rgba(13, 110, 253, 0.2);
        }

        .btn-back {
            background: var(--primary);
            color: white;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            border: none;
            width: fit-content;
        }

        .btn-back:hover {
            background: var(--primary-dark);
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
            transform: translateY(-2px);
        }

        /* --- Floating Actions --- */
        .floating-social {
            position: fixed;
            left: 30px;
            bottom: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 100;
        }

        .social-btn {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 22px;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .social-btn:hover {
            transform: scale(1.1) rotate(5deg);
        }

        .btn-ig { background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285AEB 90%); }
        .btn-gh { background: #24292e; }

        /* --- Responsive --- */
        @media (max-width: 992px) {
            .kertas {
                flex-direction: column;
            }
            .kiri, .kanan {
                width: 100%;
            }
            .kanan {
                padding: 40px 30px;
            }
            .data-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .container-login {
                padding: 30px 20px;
            }
            .nama-wrapper h2 {
                font-size: 22px;
            }
        }

    </style>
</head>

<body>

    <!-- SECTION: LOGIN -->
    <div id="login">
        <div class="container-login">
            <img src="logo.png" class="logo-login" alt="University Logo" onerror="this.src='https://cdn-icons-png.flaticon.com/512/2991/2991148.png'">
            <h1>UNIVERSITAS HAMZANWADI</h1>
            <p>Portal Akademik Mahasiswa</p>

            <div class="input-group">
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" id="nim" placeholder="Nomor Induk Mahasiswa">
                </div>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="password" placeholder="Kata Sandi">
                </div>
            </div>

            <button class="btn-login" onclick="masuk()">
                LOGIN KE SISTEM
            </button>

            <div class="signup-text">
                Belum memiliki akun? <a href="#">Daftar Sekarang</a>
            </div>
        </div>
    </div>

    <!-- SECTION: BIODATA -->
    <div id="biodata">
        <div class="kertas">
            
            <!-- LEFT: Profile Info -->
            <div class="kiri">
                <div class="foto-container">
                    <img src="foto.jpg" class="foto" alt="Profile Photo" onerror="this.src='https://ui-avatars.com/api/?name=Dina+Amalina&background=random&size=200'">
                </div>

                <div class="nama-wrapper">
                    <h2>Dina Amalina</h2>
                    <p>Sistem Informasi</p>
                </div>

                <div class="sidebar-item">
                    <div class="sidebar-title">Kontak Person</div>
                    <div class="sidebar-content">
                        <i class="fas fa-phone"></i> 085945708410 <br>
                        <i class="fas fa-envelope"></i> dinaamalina30@gmail.com <br>
                        <i class="fas fa-map-marker-alt"></i> Perian, Montong Gading Lombok Timur, NTB
                    </div>
                </div>

                <div class="sidebar-item">
                    <div class="sidebar-title">Organisasi</div>
                    <div class="sidebar-content">
                        • HMPS Sistem Informasi <br>
                        • PPQ Hamzanwadi
                    </div>
                </div>

                <div class="sidebar-item">
                    <div class="sidebar-title">Media Sosial</div>
                    <div class="social-links">
                        <a href="https://www.instagram.com/dinaxy3" target="_blank"><i class="fab fa-instagram"></i> @dinaxy3</a>
                        <a href="https://github.com/dynakom" target="_blank"><i class="fab fa-github"></i> @dynakom</a>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Detailed Content -->
            <div class="kanan">
                <div class="section-title">
                    <i class="fas fa-user-tie"></i> Tentang Saya
                </div>
                <div class="about-text">
                    Saya merupakan seorang mahasiswa yang berdedikasi tinggi di Program Studi Sistem Informasi Universitas Hamzanwadi. Memiliki antusiasme yang kuat dalam eksplorasi teknologi informasi, analisis proses bisnis, serta pengembangan antarmuka pengguna yang modern dan intuitif. Berkomitmen untuk terus belajar dan mengasah keterampilan demi memberikan kontribusi positif di era digital.
                </div>

                <div class="section-title">
                    <i class="fas fa-university"></i> Informasi Akademik
                </div>
                <div class="data-grid">
                    <div class="data-item">
                        <div class="data-label">Nama Lengkap</div>
                        <div class="data-value">Dina Amalina</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Nomor Induk Mahasiswa</div>
                        <div class="data-value">240601050</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Fakultas</div>
                        <div class="data-value">Teknik</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Program Studi</div>
                        <div class="data-value">Sistem Informasi</div>
                    </div>
                    <div class="data-item" style="grid-column: span 2;">
                        <div class="data-label">Perguruan Tinggi</div>
                        <div class="data-value">Universitas Hamzanwadi</div>
                    </div>
                </div>

                <div class="section-title">
                    <i class="fas fa-graduation-cap"></i> Riwayat Pendidikan
                </div>
                <div class="data-grid">
                    <div class="data-item">
                        <div class="data-label">Tingkat SD/MI</div>
                        <div class="data-value">MI NW SERIJATA</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Tingkat SMP/Mts</div>
                        <div class="data-value">MTS NWDI PERIAN</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Tingkat SMA/MA</div>
                        <div class="data-value">MA NWDI PERIAN</div>
                    </div>
                    <div class="data-item">
                        <div class="data-label">Pendidikan Tinggi</div>
                        <div class="data-value">Universitas Hamzanwadi</div>
                    </div>
                </div>

                <div class="section-title">
                    <i class="fas fa-sparkles"></i> Keahlian & Keterampilan
                </div>
                
                <div class="skill-container">
                    <!-- Skill Card 1 -->
                    <div class="skill-card">
                        <div class="skill-info">
                            <span class="skill-name"><i class="fab fa-html5"></i> HTML/CSS</span>
                            <span class="skill-perc">87%</span>
                        </div>
                        <div class="skill-progress-wrap">
                            <div class="skill-progress-bar" data-width="87%"></div>
                        </div>
                    </div>
                    
                    <!-- Skill Card 2 -->
                    <div class="skill-card">
                        <div class="skill-info">
                            <span class="skill-name"><i class="fab fa-php"></i> PHP/MySQL</span>
                            <span class="skill-perc">80%</span>
                        </div>
                        <div class="skill-progress-wrap">
                            <div class="skill-progress-bar" data-width="80%"></div>
                        </div>
                    </div>

                    <!-- Skill Card 3 -->
                    <div class="skill-card">
                        <div class="skill-info">
                            <span class="skill-name"><i class="fas fa-palette"></i> UI/UX Design</span>
                            <span class="skill-perc">85%</span>
                        </div>
                        <div class="skill-progress-wrap">
                            <div class="skill-progress-bar" data-width="85%"></div>
                        </div>
                    </div>

                    <!-- Skill Card 4 -->
                    <div class="skill-card">
                        <div class="skill-info">
                            <span class="skill-name"><i class="fas fa-microchip"></i> System Analysis</span>
                            <span class="skill-perc">90%</span>
                        </div>
                        <div class="skill-progress-wrap">
                            <div class="skill-progress-bar" data-width="90%"></div>
                        </div>
                    </div>
                </div>

                <div class="section-title">
                    <i class="fas fa-project-diagram"></i> Karya Saya
                </div>
                <div class="about-text">
                    Berikut adalah salah satu website karya yang telah saya kembangkan: <br>
                    <a href="https://dynakom.github.io/NihonGo/" target="_blank" style="color: var(--primary); font-weight: 600; text-decoration: none;">
                        <i class="fas fa-external-link-alt"></i> dynakom.github.io/NihonGo/
                    </a>
                </div>

                <div class="section-title">
                    <i class="fas fa-quote-left"></i> Motto Hidup
                </div>
                <div class="motto-card">
                    "Belajar dari setiap kegagalan, bersyukur atas apa yang dimiliki, dan terus berkembang tanpa batas."
                </div>

                <button class="btn-back" onclick="kembali()">
                    <i class="fas fa-arrow-left"></i> KEMBALI KE LOGIN
                </button>
            </div>
        </div>
    </div>

    <!-- Floating Social Widgets -->
    <div class="floating-social">
        <a href="https://www.instagram.com/dinaxy3" class="social-btn btn-ig" title="Instagram" target="_blank">
            <i class="fab fa-instagram"></i>
        </a>
        <a href="https://github.com/dynakom" class="social-btn btn-gh" title="GitHub" target="_blank">
            <i class="fab fa-github"></i>
        </a>
    </div>

    <script>
        function masuk() {
            const nim = document.getElementById("nim").value.trim();
            const password = document.getElementById("password").value.trim();

            if (nim === "" || password === "") {
                alert("Peringatan: NIM dan Password tidak boleh kosong!");
            } else {
                const loginSec = document.getElementById("login");
                const bioSec = document.getElementById("biodata");
                
                loginSec.style.transition = "opacity 0.5s ease";
                loginSec.style.opacity = "0";
                
                setTimeout(() => {
                    loginSec.style.display = "none";
                    bioSec.style.display = "block";
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    
                    animateSkillBars();
                }, 500);
            }
        }

        function kembali() {
            const loginSec = document.getElementById("login");
            const bioSec = document.getElementById("biodata");

            bioSec.style.transition = "opacity 0.5s ease";
            bioSec.style.opacity = "0";

            setTimeout(() => {
                bioSec.style.display = "none";
                bioSec.style.opacity = "1";
                loginSec.style.display = "flex";
                loginSec.style.opacity = "1";
            }, 500);
        }

        function animateSkillBars() {
            const bars = document.querySelectorAll('.skill-progress-bar');
            bars.forEach(bar => {
                const width = bar.getAttribute('data-width');
                bar.style.width = '0';
                setTimeout(() => {
                    bar.style.width = width;
                }, 100);
            });
        }
    </script>
</body>
</html>