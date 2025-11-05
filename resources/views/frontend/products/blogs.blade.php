
{{-- resources/views/frontend/products/furniture-on-rent.blade.php --}}

@extends('frontend.layouts.master')

@section('title')
    Bikes on Rent | {{ $settings->site_name }}
@endsection

@section('content')
<!-- Banner Section -->


<section class="blog-section">
    <div class="card-grid">
        <div class="blog-card">
            <div class="card-image-container">
                <img src="https://picsum.photos/400/250?random=1" alt="A quiet forest path" class="card-image">
            </div>
            <div class="card-content">
                <h3 class="card-title">The Art of Minimalist Living</h3>
                <p class="card-info">
                    <span class="card-date">October 1, 2025</span> | 
                    <span class="card-author">By Jane Doe</span>
                </p>
                <p class="card-excerpt">
                    Discover how decluttering your space can lead to a more focused and peaceful mind. Small changes for a big impact.
                </p>
                <a href="#" class="card-link">Read More &rarr;</a>
            </div>
        </div>

        <div class="blog-card">
            <div class="card-image-container">
                <img src="https://picsum.photos/400/250?random=2" alt="A steaming cup of coffee next to a notebook" class="card-image">
            </div>
            <div class="card-content">
                <h3 class="card-title">10 Tips for Remote Work Success</h3>
                <p class="card-info">
                    <span class="card-date">September 25, 2025</span> | 
                    <span class="card-author">By John Smith</span>
                </p>
                <p class="card-excerpt">
                    Boost your productivity and maintain work-life balance when working from home with these essential strategies.
                </p>
                <a href="#" class="card-link">Read More &rarr;</a>
            </div>
        </div>
        
        <div class="blog-card">
            <div class="card-image-container">
                <img src="https://picsum.photos/400/250?random=3" alt="A mountain landscape at sunrise" class="card-image">
            </div>
            <div class="card-content">
                <h3 class="card-title">Hiking the European Alps</h3>
                <p class="card-info">
                    <span class="card-date">September 15, 2025</span> | 
                    <span class="card-author">By Travel Buddy</span>
                </p>
                <p class="card-excerpt">
                    A comprehensive guide to planning your first multi-day trek through the stunning peaks and valleys of the Alps.
                </p>
                <a href="#" class="card-link">Read More &rarr;</a>
            </div>
        </div>
        
        <div class="blog-card">
            <div class="card-image-container">
                <img src="https://picsum.photos/400/250?random=4" alt="Close-up of keyboard and code on a monitor" class="card-image">
            </div>
            <div class="card-content">
                <h3 class="card-title">Mastering Modern CSS Grid</h3>
                <p class="card-info">
                    <span class="card-date">August 30, 2025</span> | 
                    <span class="card-author">By Dev Guy</span>
                </p>
                <p class="card-excerpt">
                    Dive deep into CSS Grid properties and create complex, flexible layouts with surprisingly little code.
                </p>
                <a href="#" class="card-link">Read More &rarr;</a>
            </div>
        </div>
        
        <div class="blog-card">
            <div class="card-image-container">
                <img src="https://picsum.photos/400/250?random=5" alt="Fresh baked bread on a cooling rack" class="card-image">
            </div>
            <div class="card-content">
                <h3 class="card-title">Sourdough Starter Secrets</h3>
                <p class="card-info">
                    <span class="card-date">August 20, 2025</span> | 
                    <span class="card-author">By Chef Baker</span>
                </p>
                <p class="card-excerpt">
                    Troubleshooting common issues with your starter and achieving that perfect open crumb structure every time.
                </p>
                <a href="#" class="card-link">Read More &rarr;</a>
            </div>
        </div>

        <div class="blog-card">
            <div class="card-image-container">
                <img src="https://picsum.photos/400/250?random=6" alt="A person meditating outdoors" class="card-image">
            </div>
            <div class="card-content">
                <h3 class="card-title">The Power of a Digital Detox</h3>
                <p class="card-info">
                    <span class="card-date">August 10, 2025</span> | 
                    <span class="card-author">By Mindful Me</span>
                </p>
                <p class="card-excerpt">
                    How taking a break from screens can reset your focus, improve sleep, and reduce overall stress levels.
                </p>
                <a href="#" class="card-link">Read More &rarr;</a>
            </div>
        </div>
        
    </div>
</section>

{{-- Custom Styles --}}

<style> 

    /* Basic Reset and Variables for Clean Styling */
.blog-section {
    padding: 40px 20px;
    background-color: #f4f7f6; /* Light background for the section */
    font-family: sans-serif; /* Use a common, readable font */
}

/* --- Card Grid Layout (The core of responsiveness) --- */
.card-grid {
    display: flex;
    flex-wrap: wrap; /* Allows cards to wrap to the next line */
    gap: 30px; /* Space between cards */
    max-width: 1200px; /* Max width of the content area */
    margin: 0 auto; /* Center the grid */
}

/* --- Individual Card Styling --- */
.blog-card {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    overflow: hidden; /* Ensures image borders are rounded with the card */
    display: flex; /* Makes the card content flow nicely */
    flex-direction: column;
    transition: transform 0.3s ease; /* Hover effect */
    /* Set the initial width for mobile (100% width) */
    width: 100%;
}

.blog-card:hover {
    transform: translateY(-5px); /* Lift the card slightly on hover */
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

/* --- Image Styling --- */
.card-image-container {
    height: 200px; /* Fixed height for consistency */
    overflow: hidden;
}

.card-image {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Ensures the image covers the container without distortion */
    display: block;
    transition: transform 0.5s ease;
}

.blog-card:hover .card-image {
    transform: scale(1.05); /* Slight zoom on hover */
}

/* --- Content Styling --- */
.card-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1; /* Allows content to take up remaining vertical space */
}

.card-title {
    font-size: 1.5em;
    color: #333;
    margin-top: 0;
    margin-bottom: 10px;
}

.card-info {
    font-size: 0.85em;
    color: #666;
    margin-bottom: 15px;
}

.card-excerpt {
    font-size: 1em;
    color: #555;
    margin-bottom: 20px;
}

.card-link {
    margin-top: auto; /* Pushes the link to the bottom */
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
    align-self: flex-start; /* Aligns the link to the start */
    padding-bottom: 2px;
    border-bottom: 2px solid transparent;
    transition: border-bottom 0.3s ease;
}

.card-link:hover {
    border-bottom: 2px solid #007bff;
}


/* ================================================= */
/* --- RESPONSIVENESS (Media Queries) --- */
/* ================================================= */

/* Tablet (Screens 600px and up) - 2 Columns */
@media (min-width: 600px) {
    .blog-card {
        /* Calculates the width for two columns with a 30px gap */
        width: calc(50% - 15px); 
    }
}

/* Desktop (Screens 992px and up) - 3 Columns */
@media (min-width: 992px) {
    .blog-card {
        /* Calculates the width for three columns with a 30px gap */
        width: calc(33.333% - 20px); 
    }
}
</style>


{{-- JavaScript --}}

@endsection