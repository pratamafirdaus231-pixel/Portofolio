<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portofolio Profesional</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #eef1f5;
            color: #333;
        }

        header {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #4a90e2, #007bff);
            color: #fff;
            animation: fadeIn 1.5s ease;
        }
        header h1 {
            margin: 0;
            font-size: 3rem;
            letter-spacing: 2px;
        }
        header p {
            margin-top: 10px;
            font-size: 1.2rem;
            opacity: 0.9;
        }

        nav {
            display: flex;
            justify-content: center;
            gap: 25px;
            padding: 15px;
            background: #fff;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
            animation: slideDown 1s ease;
        }
        nav a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 8px;
            transition: 0.3s;
        }
        nav a:hover {
            background: #007bff;
            color: #fff;
            transform: scale(1.1);
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 50px auto;
        }
        .section {
            background: #fff;
            padding: 40px;
            border-radius: 14px;
            margin-bottom: 35px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.08);
            opacity: 0;
            animation: fadeIn 0.8s ease forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .profile-wrapper {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        .profile-img {
            width: 180px;
            height: 180px;
            border-radius: 20px;
            object-fit: cover;
            transition: 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .profile-img:hover {
            transform: scale(1.08) rotate(1deg);
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        h2 {
            margin-bottom: 20px;
            color: #0d47a1;
            font-size: 26px;
        }

        .skills span {
            display: inline-block;
            background: #0d47a1;
            color: #fff;
            padding: 8px 15px;
            margin: 5px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s ease;
        }
        .skills span:hover {
            transform: scale(1.1);
            background: #082b6b;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        #sosial a {
            transition: 0.3s ease;
            padding: 8px 5px;
            border-radius: 10px;
        }
        #sosial a:hover {
            transform: translateX(8px) scale(1.05);
            background: #eef4ff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.12);
        }

        footer {
            text-align: center;
            padding: 25px;
            background: #0d47a1;
            color: #fff;
            margin-top: 60px;
        }

        a.contact {
            color: #0d47a1;
            text-decoration: none;
            font-weight: bold;
        }
        a.contact:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<header id="home">
    <h1>Nama Anda</h1>
    <p>Profesional • Web Developer • Freelancer</p>
</header>

<nav>
    <a href="#home">Home</a>
    <a href="#profil">Profil</a>
    <a href="#resume">Resume</a>
    <a href="#portofolio">Portofolio</a>
    <a href="#sosial">Sosial Media</a>
    <a href="#kontak">Kontak</a>
</nav>

<div class="container">

    <section id="profil" class="section">
        <div class="profile-wrapper">
            <img src="https://via.placeholder.com/180" alt="Foto Profil" class="profile-img">
            <div>
                <h2>Profil Saya</h2>
                <p>
                    Saya adalah seorang profesional di bidang teknologi dan pengembangan web.
                    Berpengalaman sebagai full-stack developer dalam berbagai proyek modern,
                    responsif, dan selalu berfokus pada hasil berkualitas tinggi.
                </p>
                <h3>Kemampuan</h3>
                <div class="skills">
                    <span>HTML</span>
                    <span>CSS</span>
                    <span>JavaScript</span>
                    <span>PHP</span>
                    <span>Laravel</span>
                    <span>UI/UX</span>
                </div>
            </div>
        </div>
    </section>

    <section id="resume" class="section">
        <h2>Resume</h2>
        <h3>Pengalaman Kerja</h3>
        <ul>
            <li><strong>Web Developer Freelance</strong> (2020 - Sekarang)</li>
            <li><strong>Frontend Developer - ABC Tech</strong> (2018 - 2020)</li>
        </ul>

        <h3>Pendidikan</h3>
        <ul>
            <li><strong>S1 Teknik Informatika</strong> - Universitas Contoh Indonesia</li>
        </ul>

        <h3>Sertifikasi</h3>
        <ul>
            <li>Certified Web Developer</li>
            <li>UI/UX Design Fundamentals</li>
        </ul>
    </section>

    <section id="portofolio" class="section">
        <h2>Portofolio</h2>
        <ul>
            <li>Website Company Profile</li>
            <li>Aplikasi Kasir Berbasis Web</li>
            <li>Landing Page Produk</li>
            <li>Portfolio Designer Modern</li>
        </ul>
    </section>

    <section id="sosial" class="section">
        <h2>Media Sosial</h2>
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="#" style="font-size: 2rem; color: #1877f2;"><i class="fab fa-facebook-f"></i></a>
            <a href="#" style="font-size: 2rem; color: #e4405f;"><i class="fab fa-instagram"></i></a>
            <a href="#" style="font-size: 2rem; color: #1da1f2;"><i class="fab fa-twitter"></i></a>
            <a href="#" style="font-size: 2rem; color: #0077b5;"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </section>

    <section id="kontak" class="section">
        <h2>Kontak</h2>
        <p>Email: <a href="mailto:emailanda@example.com" class="contact">emailanda@example.com</a></p>
        <p>WhatsApp: <a href="https://wa.me/6281234567890" class="contact">+62 812-3456-7890</a></p>
    </section>
</div>

<footer>
    &copy; 2025 Portofolio Profesional Anda
</footer>

</body>
</html>