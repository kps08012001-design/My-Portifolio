<?php

require_once 'dbconfig.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kaung Pyae Sone | Portfolio</title>
    
    <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- AOS Animation CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        /* --- CSS Variables for Easy Theming --- */
        :root {
            --bg-color: #081b29;
            --second-bg-color: #112e42;
            --text-color: #ededed;
            --main-color: #00abf0;
            --main-gradient: linear-gradient(135deg, #00abf0 0%, #00d2ff 100%);
            --card-bg: rgba(17, 46, 66, 0.7);
            --border-light: rgba(0, 171, 240, 0.15);
        }

        /* --- General Settings --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* --- Helper Classes --- */
        .text-gradient {
            background: var(--main-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }

        /* --- Navigation & Header --- */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background-color: rgba(8, 27, 41, 0.75);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: 0.3s;
        }

        nav {
            width: 100%;
            padding: 18px 10%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 26px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .logo span {
            color: var(--main-color);
        }

        .navlinks {
            display: flex;
            gap: 35px;
        }

        .navlinks a {
            text-decoration: none;
            font-size: 16px;
            color: var(--text-color);
            font-weight: 500;
            transition: 0.3s;
            position: relative;
        }

        .navlinks a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0;
            height: 2px;
            background: var(--main-gradient);
            transition: 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .navlinks a:hover::after {
            width: 100%;
        }

        .navlinks a:hover {
            color: var(--main-color);
        }

        #menu-toggle {
            display: none;
            font-size: 2.5rem;
            color: var(--text-color);
            cursor: pointer;
        }

        /* --- Common Section Styles --- */
        section {
            min-height: 100vh;
            padding: 120px 10% 60px;
        }

        .heading {
            font-size: 45px;
            text-align: center;
            margin-bottom: 70px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .heading span {
            color: var(--main-color);
            text-shadow: 0 0 20px rgba(0, 171, 240, 0.4);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 35px;
            background: var(--main-gradient);
            border-radius: 40px;
            color: var(--bg-color);
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.4s ease;
            border: none;
            box-shadow: 0 8px 20px rgba(0, 171, 240, 0.3);
            cursor: pointer;
        }

        .btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 171, 240, 0.5);
        }

        /* --- Home Section --- */
        .home {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        .home-content {
            flex: 1;
        }

        .home-content h3 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .home-content h1 {
            font-size: 58px;
            font-weight: 800;
            margin: 5px 0 15px;
            line-height: 1.1;
        }

        .home-content p {
            font-size: 16px;
            line-height: 1.9;
            margin: 20px 0 35px;
            color: #cbd5e1;
            max-width: 600px;
        }

        .home-sci {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
        }

        .home-sci a {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 48px;
            height: 48px;
            background: rgba(0, 171, 240, 0.1);
            border: 2px solid var(--main-color);
            border-radius: 50%;
            font-size: 24px;
            color: var(--main-color);
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .home-sci a:hover {
            background: var(--main-color);
            color: var(--bg-color);
            box-shadow: 0 0 25px var(--main-color);
            transform: translateY(-8px) scale(1.1);
        }

        /* --- Glowing Circle (Images) --- */
        .home-img, .about-img {
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .glowing-circle {
            width: 380px;
            height: 380px;
            border-radius: 50%;
            padding: 8px;
            background: var(--main-gradient);
            animation: float 6s ease-in-out infinite;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 0 40px rgba(0, 171, 240, 0.3);
        }

        .glowing-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 6px solid var(--bg-color);
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        /* --- Skills Section --- */
        .skills { background: var(--second-bg-color); position: relative; z-index: 1;}

        .skills-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .skills-box {
            background: rgba(8, 27, 41, 0.8);
            padding: 40px 30px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .skills-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: var(--main-gradient);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .skills-box:hover {
            transform: translateY(-15px);
            border-color: rgba(0, 171, 240, 0.3);
            box-shadow: 0 20px 40px rgba(0, 171, 240, 0.2);
        }

        .skills-box:hover::before {
            opacity: 0.05;
        }

        .skills-box i {
            font-size: 65px;
            background: var(--main-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
            transition: 0.4s;
            display: inline-block;
        }
        
        .skills-box:hover i {
            transform: scale(1.1);
        }

        .skills-box h3 {
            font-size: 22px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .skills-box p {
            font-size: 15px;
            color: #94a3b8;
            line-height: 1.7;
        }

        /* --- About Section --- */
        .about {
            display: flex;
            align-items: center;
            gap: 80px;
        }

        .about-content h3 {
            font-size: 30px;
            margin-bottom: 25px;
            color: var(--text-color);
        }
        
        .about-content h3 span {
            color: var(--main-color);
        }

        .about-content p {
            font-size: 16px;
            line-height: 1.9;
            color: #cbd5e1;
            margin-bottom: 20px;
            text-align: justify;
        }

        /* --- Projects Section --- */
        .projects { background: var(--second-bg-color); }

        .projects-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }

        .project-card {
            background: var(--card-bg);
            padding: 40px 30px;
            border-radius: 24px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.03);
            border-bottom: 4px solid var(--main-color);
            transition: all 0.4s ease;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            position: relative;
            backdrop-filter: blur(5px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .project-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 171, 240, 0.15);
            border-color: rgba(0, 171, 240, 0.2);
        }

        .project-card i.bx {
            font-size: 55px;
            color: var(--main-color);
            margin-bottom: 25px;
            transition: transform 0.4s ease;
        }
        
        .project-card:hover i.bx {
            transform: scale(1.1) translateY(-5px);
        }

        .project-card h3 {
            font-size: 24px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .project-card p {
            font-size: 15px;
            color: #94a3b8;
            margin-bottom: 25px;
            line-height: 1.6;
            flex-grow: 1;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.05);
        }

        .badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .btn-source {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 25px;
            background: rgba(0, 171, 240, 0.1);
            color: var(--main-color); 
            text-decoration: none;
            border-radius: 30px;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 171, 240, 0.3);
            width: 100%;
        }

        .project-card:hover .btn-source {
            background: var(--main-gradient);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 5px 15px rgba(0, 171, 240, 0.3);
        }

        /* --- Contact Section --- */
        .contact { background: var(--bg-color); }

        .contact-row {
            display: flex;
            gap: 60px;
            background: rgba(17, 46, 66, 0.5);
            padding: 50px;
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 20px 50px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }

        form { flex: 1.2; }

        .input-box {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 20px;
        }

        .input-box input, form textarea {
            width: 100%;
            padding: 18px 20px;
            background: rgba(8, 27, 41, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 15px;
            outline: none;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .input-box input { flex: 1 1 45%; }

        .input-box input:focus, form textarea:focus {
            border-color: var(--main-color);
            box-shadow: 0 0 15px rgba(0, 171, 240, 0.2);
            background: rgba(8, 27, 41, 0.9);
        }
        
        .input-box input::placeholder, form textarea::placeholder {
            color: #94a3b8;
        }

        form textarea {
            resize: none;
            margin-bottom: 25px;
        }

        .contact-info {
            flex: 0.8;
            display: flex;
            flex-direction: column;
            gap: 35px;
            justify-content: center;
            padding-left: 20px;
            border-left: 1px solid rgba(255,255,255,0.05);
        }

        .contact-info p {
            display: flex;
            align-items: center;
            font-size: 17px;
            color: #cbd5e1;
            transition: 0.3s ease;
        }

        .contact-info i {
            width: 55px;
            height: 55px;
            background: rgba(0, 171, 240, 0.1);
            color: var(--main-color);
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 24px;
            margin-right: 20px;
            border: 1px solid rgba(0, 171, 240, 0.3);
            transition: all 0.4s ease;
        }

         .contact-info p:hover i {
            background: var(--main-gradient);
            color: #fff;
            box-shadow: 0 10px 20px rgba(0, 171, 240, 0.4);
            transform: translateY(-3px);
            border-color: transparent;
        }
        
        .contact-info p:hover {
            color: #fff;
        }

        /* --- Footer --- */
        .footer {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 10%;
            background: #06131d;
            position: relative;
            border-top: 1px solid rgba(255,255,255,0.02);
        }

        .footer-text p {
            font-size: 15px;
            color: #94a3b8;
            text-align: center;
        }

        .footer-iconTop {
            position: absolute;
            right: 10%;
        }

        .footer-iconTop a {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px;
            background: var(--main-gradient);
            border-radius: 12px;
            transition: all 0.4s ease;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0, 171, 240, 0.3);
        }

        .footer-iconTop a i {
            font-size: 24px;
            color: #fff;
        }

        .footer-iconTop a:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 171, 240, 0.5);
        }

        /* --- Responsive Layout --- */
        @media (max-width: 1024px) {
            .contact-row { flex-direction: column; }
            .contact-info { border-left: none; border-top: 1px solid rgba(255,255,255,0.05); padding-left: 0; padding-top: 30px;}
        }
        
        @media (max-width: 991px) {
            section { padding: 100px 5% 50px; }
            .home, .about {
                flex-direction: column;
                text-align: center;
                gap: 50px;
            }
            .home-content h1 { font-size: 45px; }
            .home-sci { justify-content: center; }
            .glowing-circle { width: 320px; height: 320px; }
        }

        @media (max-width: 768px) {
            nav { padding: 20px 5%; }
            #menu-toggle { display: block; }
            .navlinks {
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: rgba(8, 27, 41, 0.95);
                backdrop-filter: blur(10px);
                flex-direction: column;
                text-align: center;
                padding: 20px 0;
                box-shadow: 0 10px 20px rgba(0,0,0,0.3);
                clip-path: polygon(0 0, 100% 0, 100% 0, 0 0);
                transition: 0.4s ease-in-out;
            }
            .navlinks.active {
                clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
            }
            .navlinks a { display: block; margin: 20px 0; }
            .glowing-circle { width: 280px; height: 280px; }
            .footer { flex-direction: column; text-align: center; gap: 20px; }
            .footer-iconTop { position: static; margin-top: 10px; }
            .contact-row { padding: 30px; }
            .input-box input { flex: 1 1 100%; }
        }

        /* --- SweetAlert Customization --- */
        .swal2-popup {
            border-radius: 24px !important;
            border: 1px solid rgba(0, 171, 240, 0.2) !important;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5) !important;
            backdrop-filter: blur(15px) !important;
            background: rgba(17, 46, 66, 0.95) !important;
        }
        .swal2-styled.swal2-confirm {
            border-radius: 30px !important;
            padding: 12px 35px !important;
            font-weight: 600 !important;
            background: linear-gradient(135deg, #00abf0, #00d2ff) !important;
            box-shadow: 0 8px 20px rgba(0, 171, 240, 0.3) !important;
            transition: all 0.3s ease !important;
        }
        .swal2-styled.swal2-confirm:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 12px 25px rgba(0, 171, 240, 0.5) !important;
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <a href="#" class="logo">Web <span>Developer</span></a>
            <i class='bx bx-menu' id="menu-toggle"></i>
            <div class="navlinks" id="navlinks">
                <a href="#home">Home</a>
                <a href="#skills">Skills</a>
                <a href="#about">About</a>
                <a href="#projects">Projects</a>
                <a href="#contact">Contact</a>
            </div>
        </nav>
    </header>

    <main>
        <!-- Home Section -->
        <section class="home" id="home">
            <div class="home-content" data-aos="fade-right" data-aos-duration="1000">
                <h3><span class="text-gradient">Hello, It's Me</span></h3>
                <h1><span class="text-gradient">Kaung Pyae Sone</span></h1>
                <h3>And I'm a <span class="text" style="color: var(--main-color);"></span></h3>
                <p>I am a highly motivated <b style="color: #fff;">Junior Web Developer</b> with an IT Diploma, specialized in building functional and responsive web applications. I have a strong passion for creating intuitive designs and complex backend systems, including features like dynamic Shopping Carts and Inventory Management Logic.</p>
                
                <div class="home-sci">
                    <a href="https://www.facebook.com/KaungPyaeSone/" target="_blank"><i class='bx bxl-facebook'></i></a>
                    <a href="https://github.com/kps08012001-design" target="_blank"><i class='bx bxl-github'></i></a>
                    <a href="mailto:KPS08012001@gmail.com"><i class='bx bxs-envelope'></i></a>
                </div>
                <a href="#contact" class="btn">Hire Me <i class='bx bx-right-arrow-alt' style="font-size: 20px;"></i></a>
            </div>

            <div class="home-img" data-aos="fade-left" data-aos-duration="1000">
                <div class="glowing-circle">
                    <!-- Placeholderကို သင့်ဓာတ်ပုံ အစစ်လမ်းကြောင်းနှင့် ပြောင်းပါ -->
                    <img src="../12+13/image/Profile.jpg" alt="Kaung Pyae Sone" onerror="this.src='https://via.placeholder.com/350x350?text=Profile+Photo'">
                </div>
            </div>
        </section>

        <!-- Skills Section -->
        <section class="skills" id="skills">
            <h2 class="heading" data-aos="fade-up">Featured <span>Skills</span></h2>
            <div class="skills-row">
                <div class="skills-box" data-aos="fade-up" data-aos-delay="100">
                    <i class='bx bx-code-alt'></i>
                    <h3>Backend Development</h3>
                    <p>Building robust and scalable server-side applications using <b>PHP</b> and <b>Java</b>. Focused on implementing secure business logic and efficient API integrations.</p>
                </div>
                <div class="skills-box" data-aos="fade-up" data-aos-delay="200">
                    <i class='bx bxl-html5'></i>
                    <h3>Frontend Design</h3>
                    <p>Creating responsive, modern, and interactive User Interfaces using HTML5, CSS3, and JavaScript/jQuery.</p>
                </div>
                <div class="skills-box" data-aos="fade-up" data-aos-delay="300">
                    <i class='bx bx-data'></i>
                    <h3>Database Management</h3>
                    <p>Strong understanding of Database Design, Data Normalization, and writing efficient Queries using <b>MySQL</b>.</p>
                </div>
                <div class="skills-box" data-aos="fade-up" data-aos-delay="400">
                   <i class='bx bxl-git'></i>
                    <h3>Version Control</h3>
                    <p>Managing project versions systematically and collaborating with team members using Git and GitHub.</p>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about" id="about">
            <div class="about-img" data-aos="zoom-in" data-aos-duration="1000">
                <div class="glowing-circle">
                    <img src="../12+13/image/Profile.jpg" alt="Kaung Pyae Sone" onerror="this.src='https://via.placeholder.com/350x350?text=Profile+Photo'">
                </div>
            </div>
            <div class="about-content" data-aos="fade-left" data-aos-duration="1000">
                <h2 class="heading" style="text-align:left; margin-bottom: 20px;">About <span>Me</span></h2>
                <p>I hold a <strong style="color:#fff;">B.Sc. in Zoology</strong>, but my deep-rooted passion for technology led me to pursue an IT Diploma and specialize in Web Development. As a Junior Web Developer, I enjoy the challenge of turning complex ideas into functional, user-friendly applications.</p>
                
                <p>During my learning journey, I have focused on PHP and Java, along with modern frontend technologies. One of my proudest achievements is developing a Virtual Shopping Mall project, where I successfully implemented intricate features like dynamic Shopping Carts and 'Stock Limit' Inventory logic. This project sharpened my ability to solve real-world problems through clean and efficient code.</p>
                
                <p>I am also dedicated to continuous professional growth, having passed the <strong style="color:#fff;">JLPT N4</strong> for Japanese language proficiency and the <strong style="color:#fff;">ITPEC IT Passport (IP)</strong> examination. I am a lifelong learner, eager to contribute my technical skills and collaborative mindset to a forward-thinking team.</p>
                <a href="#projects" class="btn" style="margin-top: 15px;">View Projects</a>
            </div>
        </section>

        <!-- Projects Section -->
        <section class="projects" id="projects">
            <h2 class="heading" data-aos="fade-up">Recent <span>Projects</span></h2>
            <div class="projects-container">
                
                <!-- Project 1: Romance-Web -->
                <div class="project-card" data-aos="fade-up" data-aos-duration="1000">
                    <i class='bx bx-heart'></i>
                    <h3>Romance-Web</h3>
                    <p>A web application built with HTML, focusing on romantic UI design and responsive layout elements.</p>
                    <div>
                        <span class="badge" style="color: #e34c26;"><span class="badge-dot" style="background: #e34c26;"></span> HTML</span>
                    </div>
                    <div class="project-links">
                        <a href="https://github.com/kps08012001-design/Romance-Web" target="_blank" class="btn-source">
                            <i class='bx bxl-github' style="font-size: 20px;"></i> Source Code
                        </a>
                    </div>
                </div>

                <!-- Project 2: Cyber-App-git -->
                <div class="project-card" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                    <i class='bx bx-shield-alt-2'></i>
                    <h3>Cyber-App-git</h3>
                    <p>Backend-focused application utilizing PHP for secure server-side logic and database operations.</p>
                    <div>
                        <span class="badge" style="color: #6181b6;"><span class="badge-dot" style="background: #6181b6;"></span> PHP</span>
                    </div>
                    <div class="project-links">
                        <a href="https://github.com/kps08012001-design/Cyber-App-git" target="_blank" class="btn-source">
                            <i class='bx bxl-github' style="font-size: 20px;"></i> Source Code
                        </a>
                    </div>
                </div>

                <!-- Project 3: Cyber-App -->
                <div class="project-card" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                    <i class='bx bx-code-block'></i>
                    <h3>Cyber-App</h3>
                    <p>Web-based application designed with modern interface structures and clean user navigation.</p>
                    <div>
                        <span class="badge" style="color: #00abf0;"><span class="badge-dot" style="background: #00abf0;"></span> Web App</span>
                    </div>
                    <div class="project-links">
                        <a href="https://github.com/kps08012001-design/Cyber-App" target="_blank" class="btn-source">
                            <i class='bx bxl-github' style="font-size: 20px;"></i> Source Code
                        </a>
                    </div>
                </div>

                <!-- Project 4: Cyber-Security-Attendance -->
                <div class="project-card" data-aos="fade-up" data-aos-duration="1000">
                    <i class='bx bx-user-check'></i>
                    <h3>Cyber-Security-Attendance</h3>
                    <p>An attendance tracking system tailored with security-conscious UI and structured data recording.</p>
                    <div>
                        <span class="badge" style="color: #e34c26;"><span class="badge-dot" style="background: #e34c26;"></span> HTML</span>
                    </div>
                    <div class="project-links">
                        <a href="https://github.com/kps08012001-design/Cyber-Security-Attendance" target="_blank" class="btn-source">
                            <i class='bx bxl-github' style="font-size: 20px;"></i> Source Code
                        </a>
                    </div>
                </div>

                <!-- Project 5: Teachers-Meal-Record -->
                <div class="project-card" data-aos="fade-up" data-aos-delay="100" data-aos-duration="1000">
                    <i class='bx bx-dish'></i>
                    <h3>Teachers-Meal-Record</h3>
                    <p>A specialized record-keeping web interface designed to manage daily meal data efficiently.</p>
                    <div>
                        <span class="badge" style="color: #e34c26;"><span class="badge-dot" style="background: #e34c26;"></span> HTML</span>
                    </div>
                    <div class="project-links">
                        <a href="https://github.com/kps08012001-design/Teachers-Meal-Record" target="_blank" class="btn-source">
                            <i class='bx bxl-github' style="font-size: 20px;"></i> Source Code
                        </a>
                    </div>
                </div>

                <!-- Project 6: Daily-Expense -->
                <div class="project-card" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                    <i class='bx bx-wallet'></i>
                    <h3>Daily-Expense</h3>
                    <p>Personal finance tracking utility to log and categorize daily expenditures cleanly.</p>
                    <div>
                        <span class="badge" style="color: #e34c26;"><span class="badge-dot" style="background: #e34c26;"></span> HTML</span>
                    </div>
                    <div class="project-links">
                        <a href="https://github.com/kps08012001-design/Daily-Expense" target="_blank" class="btn-source">
                            <i class='bx bxl-github' style="font-size: 20px;"></i> Source Code
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact" id="contact">
            <h2 class="heading" data-aos="fade-up">Let's Work <span>Together</span></h2>
            <div class="contact-row" data-aos="fade-up" data-aos-duration="1000">
                <form action="" method="POST">
                    <div class="input-box">
                        <input type="text" name="full_name" placeholder="Full Name" required>
                        <input type="email" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="input-box">
                        <input type="tel" name="phone" placeholder="Phone Number" required oninput="this.value=this.value.replace(/[^0-9]/g,'');"> 
                        <input type="text" name="company_name" placeholder="Subject / Company (Optional)">
                    </div>
                    <textarea cols="30" rows="6" name="message" placeholder="Your Message" required></textarea>
                    <button type="submit" class="btn">Send Message <i class='bx bx-send' style="font-size: 18px; margin-left: 5px;"></i></button>
                </form>

                <!-- Contact Info -->
                <div class="contact-info">
                    <p><i class='bx bxs-phone'></i> +9509686139011</p>
                    <p><i class='bx bxs-envelope'></i> KPS08012001@gmail.com</p>
                    <p><i class='bx bxs-map'></i> Yangon (Dawbon), Myanmar</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-text">
            <p>Copyright &copy; 2026 by Kaung Pyae Sone | All Rights Reserved.</p>
        </div>
        <div class="footer-iconTop">
            <a href="#home"><i class='bx bx-up-arrow-alt'></i></a>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // 1. Mobile Menu Toggle
        const menuToggle = document.querySelector('#menu-toggle');
        const navlinks = document.querySelector('#navlinks');

        menuToggle.onclick = () => {
            navlinks.classList.toggle('active');
            menuToggle.classList.toggle('bx-x');
        };

        navlinks.onclick = () => {
            navlinks.classList.remove('active');
            menuToggle.classList.remove('bx-x');
        };

        // 2. Typing Animation
        var typed = new Typed(".text", {
            strings: ["Junior Web Developer", "Backend Enthusiast", "PHP Developer"],
            typeSpeed: 80,
            backSpeed: 50,
            backDelay: 1500,
            loop: true
        });

        // 3. Initialize Animate On Scroll (AOS)
        AOS.init({
            once: true,
            offset: 100,
            duration: 800
        });

        // 4. Form Submission SweetAlert (Dark & Modern Theme)
        <?php if($message_status == "success"): ?>
            Swal.fire({
                title: '<span style="color: #ededed; font-size: 28px; font-weight:700;">Thank You!</span>',
                html: '<p style="color: #94a3b8; font-size: 16px; margin-top: 5px;">Your message has been sent successfully. I will get back to you soon!</p>',
                icon: 'success',
                confirmButtonText: 'Awesome',
                color: '#ededed',
                timer: 4000,
                timerProgressBar: true
            }).then((result) => {
                window.location.href = 'portifolio.php';
            });
        <?php elseif($message_status == "error"): ?>
            Swal.fire({
                title: '<span style="color: #ededed; font-size: 28px; font-weight:700;">Oops!</span>',
                html: '<p style="color: #94a3b8; font-size: 16px; margin-top: 5px;">Something went wrong. Please try again later.</p>',
                icon: 'error',
                confirmButtonText: 'Try Again',
                color: '#ededed'
            });
        <?php endif; ?>
    </script>
</body>
</html>