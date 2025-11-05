@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || About
@endsection

@section('content')
    <!-- Custom Styles -->
    <style>
        .about-hero {
            background: linear-gradient(135deg, #fff 0%, #fff 50%, #ffff 100%) !important;
            position: relative;
            overflow: hidden;
            padding: 5rem 0 3rem;
            margin-bottom: 0;
        }
        
        .about-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="rgba(255,255,255,0.1)"><polygon points="0,0 0,100 1000,0"/></svg>');
            background-size: cover;
            background-repeat: no-repeat;
        }
        
        .about-hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }
        
        .about-hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out;
        }
        
        .breadcrumb-modern {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 0.75rem 2rem;
            display: inline-flex;
            align-items: center;
            margin-top: 1rem;
            animation: fadeInUp 1s ease-out 0.2s both;
        }
        
        .breadcrumb-modern a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .breadcrumb-modern a:hover {
            color: white;
            transform: translateY(-1px);
        }
        
        .breadcrumb-separator {
            margin: 0 1rem;
            color: rgba(255,255,255,0.7);
        }
        
        .about-container {
            /* background: linear-gradient(135deg, #f8fafc 0%, #e3f2fd 50%, #fce4ec 100%); */
            min-height: 80vh;
            position: relative;
            padding: 0;
        }
        
        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            overflow: hidden;
        }
        
        /* .floating-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), rgba(118, 75, 162, 0.1));
            animation: float 6s ease-in-out infinite;
        } */
        
        .floating-circle:nth-child(1) {
            width: 200px;
            height: 200px;
            top: 10%;
            left: 10%;
            animation-delay: 0s;
        }
        
        .floating-circle:nth-child(2) {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 15%;
            animation-delay: 2s;
        }
        
        .floating-circle:nth-child(3) {
            width: 100px;
            height: 100px;
            top: 30%;
            right: 30%;
            animation-delay: 4s;
        }
        
        .about-content-wrapper {
            position: relative;
            z-index: 2;
            padding: 4rem 0;
        }
        
        .about-card {
            background: white;
            border-radius: 30px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
            animation: fadeInUp 1s ease-out 0.4s both;
        }
        
        .about-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #667eea, #764ba2, #f093fb);
        }
        
        .about-content {
            padding: 3rem 4rem;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #000;
            position: relative;
        }
        
        .about-content::before {
            content: '"';
            position: absolute;
            top: 1rem;
            left: 2rem;
            font-size: 8rem;
            color: #e2e8f0;
            font-family: Georgia, serif;
            line-height: 1;
            z-index: 1;
        }
        
        .about-content > * {
            position: relative;
            z-index: 2;
        }
        
        .about-content h1,
        .about-content h2,
        .about-content h3,
        .about-content h4,
        .about-content h5,
        .about-content h6 {
            color: #000;
            font-weight: 700;
            margin-bottom: 1.5rem;
            margin-top: 2rem;
        }
        
        .about-content h1:first-child,
        .about-content h2:first-child,
        .about-content h3:first-child {
            margin-top: 0;
            background: linear-gradient(135deg, #000, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .about-content p {
            margin-bottom: 1.5rem;
            text-align: justify;
        }
        
        .about-content ul,
        .about-content ol {
            margin: 1.5rem 0;
            padding-left: 2rem;
        }
        
        .about-content li {
            margin-bottom: 0.5rem;
            position: relative;
        }
        
        .about-content ul li::before {
            content: '▸';
            color: #000;
            font-weight: bold;
            position: absolute;
            left: -1.5rem;
        }
        
        .about-content blockquote {
            background: linear-gradient(135deg, #f7fafc, #edf2f7);
            border-left: 5px solid #667eea;
            padding: 1.5rem 2rem;
            margin: 2rem 0;
            border-radius: 0 15px 15px 0;
            font-style: italic;
            position: relative;
        }
        
        .about-content img {
            max-width: 100%;
            height: auto;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin: 2rem 0;
            transition: transform 0.3s ease;
        }
        
        .about-content img:hover {
            transform: scale(1.02);
        }
        
        .about-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 2rem 0;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .about-content th,
        .about-content td {
            padding: 1rem 1.5rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .about-content th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
        }
        
        .about-content tr:hover {
            background: #f7fafc;
        }
        
        .stats-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 3rem 4rem;
            text-align: center;
            position: relative;
        }
        
        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="rgba(255,255,255,0.05)"><circle cx="20" cy="20" r="2"/><circle cx="50" cy="30" r="1.5"/><circle cx="80" cy="10" r="2.5"/><circle cx="30" cy="60" r="2"/><circle cx="70" cy="70" r="1.5"/><circle cx="10" cy="80" r="2.5"/></svg>');
            background-size: 200px 200px;
            animation: float 20s linear infinite;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            position: relative;
            z-index: 2;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            display: block;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .back-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        
        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            33% {
                transform: translateY(-20px) rotate(120deg);
            }
            66% {
                transform: translateY(10px) rotate(240deg);
            }
        }
        
        @media (max-width: 768px) {
            .about-hero {
                padding: 3rem 0 2rem;
            }
           
            .about-hero h1 {
                font-size: 2.5rem;
            }
            
            .about-content {
                padding: 2rem 2rem;
            }
            
            .about-content h1:first-child,
            .about-content h2:first-child,
            .about-content h3:first-child {
                font-size: 2rem;
            }
            
            .stats-section {
                padding: 2rem 2rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 1.5rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .floating-circle {
                display: none;
            }
        }
        
        @media (max-width: 576px) {
            .about-hero h1 {
                font-size: 2rem;
            }

            
            
            .about-content {
                padding: 1.5rem 1.5rem;
            }
            
            .breadcrumb-modern {
                padding: 0.5rem 1.5rem;
                font-size: 0.9rem;
            }
            
            .about-card {
                border-radius: 20px;
            }
        }
    </style>

    <!-- Hero Section -->

    <div class="custom-breadcrumb" style="background: white; padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="container">
            <nav aria-label="breadcrumb">
                <!--<ol class="breadcrumb">-->
                <!--    <li class="breadcrumb-item"><a href="{{ url('/') }}" style="color: #667eea; text-decoration: none; font-weight: 500;"><i class="fas fa-home"></i> Home</a></li>-->
                <!--    <li class="breadcrumb-item active" aria-current="page">About</li>-->
                <!--</ol>-->
            </nav>
        </div>
    </div>
    <!-- Main Content -->
    <section class="about-container">
        <!-- Floating Background Elements -->
        <div class="floating-elements">
            <div class="floating-circle"></div>
            <div class="floating-circle"></div>
            <div class="floating-circle"></div>
        </div>
        
        <div class="container about-content-wrapper">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-10">
                    <div class="about-card">
                        <div class="about-content">
                            {!!@$about->content!!}
                        </div>
                        
                        <!-- Optional Stats Section -->
                        <div class="stats-section d-none" id="statsSection">
                            <h3 class="mb-4">Our Journey in Numbers</h3>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <span class="stat-number" data-count="1000">0</span>
                                    <span class="stat-label">Happy Customers</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number" data-count="50">0</span>
                                    <span class="stat-label">Team Members</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number" data-count="5">0</span>
                                    <span class="stat-label">Years Experience</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-number" data-count="24">0</span>
                                    <span class="stat-label">Support Hours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- JavaScript for Enhanced Interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Back to top functionality
            const backToTopBtn = document.getElementById('backToTop');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.classList.add('show');
                } else {
                    backToTopBtn.classList.remove('show');
                }
            });
            
            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
            
            // Counter animation for stats (if stats section is enabled)
            const statsSection = document.getElementById('statsSection');
            if (statsSection && !statsSection.classList.contains('d-none')) {
                const observerOptions = {
                    threshold: 0.5,
                    rootMargin: '0px'
                };
                
                const observer = new IntersectionObserver(function(entries) {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounters();
                            observer.unobserve(entry.target);
                        }
                    });
                }, observerOptions);
                
                observer.observe(statsSection);
            }
            
            function animateCounters() {
                const counters = document.querySelectorAll('.stat-number[data-count]');
                
                counters.forEach(counter => {
                    const target = parseInt(counter.getAttribute('data-count'));
                    const increment = target / 50;
                    let current = 0;
                    
                    const updateCounter = () => {
                        if (current < target) {
                            current += increment;
                            counter.textContent = Math.floor(current);
                            requestAnimationFrame(updateCounter);
                        } else {
                            counter.textContent = target;
                        }
                    };
                    
                    updateCounter();
                });
            }
            
            // Smooth scroll for internal links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
            
            // Add loading animation to images
            const images = document.querySelectorAll('.about-content img');
            images.forEach(img => {
                img.addEventListener('load', function() {
                    this.style.opacity = '0';
                    this.style.transform = 'translateY(20px)';
                    this.style.transition = 'all 0.6s ease';
                    
                    setTimeout(() => {
                        this.style.opacity = '1';
                        this.style.transform = 'translateY(0)';
                    }, 100);
                });
            });
            
            // Enhanced table styling
            const tables = document.querySelectorAll('.about-content table');
            tables.forEach(table => {
                table.addEventListener('mouseover', function(e) {
                    if (e.target.tagName === 'TD') {
                        e.target.closest('tr').style.transform = 'translateX(5px)';
                    }
                });
                
                table.addEventListener('mouseout', function(e) {
                    if (e.target.tagName === 'TD') {
                        e.target.closest('tr').style.transform = 'translateX(0)';
                    }
                });
            });
        });
    </script>
@endsection