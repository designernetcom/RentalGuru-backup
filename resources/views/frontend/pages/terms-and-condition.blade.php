@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Terms and Conditions
@endsection

@section('content')
<style>
    .terms-container {
        /* background-color: #f1f3f6; */
        min-height: 100vh;
        padding: 20px 0;
        
    }
    
    .breadcrumb-flipkart {
        background: white;
        padding: 16px 0;
        margin-bottom: 20px;
        box-shadow: 0 1px 2px rgba(0,0,0,.1);
    }
    
    .breadcrumb-flipkart .breadcrumb {
        background: none;
        padding: 0;
        margin: 0;
    }
    
    .breadcrumb-flipkart .breadcrumb-item {
        color: #2874f0;
        font-size: 14px;
        font-weight: 400;
    }
    
    .breadcrumb-flipkart .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #878787;
        font-weight: bold;
    }
    
    .breadcrumb-flipkart .breadcrumb-item.active {
        color: #212121;
        font-weight: 500;
    }
    
    .terms-card {
        background: white;
        border-radius: 2px;
        box-shadow: 0 2px 4px rgba(0,0,0,.08);
        overflow: hidden;
    }
    
    .terms-header {
        background: linear-gradient(135deg, #7355b0 0%, #7355b0 100%);
        color: white;
        padding: 24px 32px;
        position: relative;
        overflow: hidden;
    }
    
    .terms-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20px;
        width: 100px;
        height: 200%;
        background: rgba(255,255,255,0.1);
        transform: rotate(15deg);
    }
    
    .terms-title {
        font-size: 28px;
        font-weight: 600;
        margin: 0;
        position: relative;
        z-index: 2;
    }
    
    .terms-subtitle {
        font-size: 14px;
        opacity: 0.9;
        margin: 8px 0 0 0;
        position: relative;
        z-index: 2;
    }
    
    .terms-content {
        padding: 32px;
        line-height: 1.6;
        color: #212121;
    }
    
    .terms-toc {
        background: #f8f9ff;
        border: 1px solid #e3f2fd;
        border-radius: 4px;
        padding: 20px;
        margin-bottom: 32px;
    }
    
    .toc-title {
        font-size: 16px;
        font-weight: 600;
        color: #2874f0;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
    }
    
    .toc-title i {
        margin-right: 8px;
    }
    
    .toc-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .toc-list li {
        padding: 8px 0;
        border-bottom: 1px solid #e8eaf6;
    }
    
    .toc-list li:last-child {
        border-bottom: none;
    }
    
    .toc-list a {
        color: #424242;
        text-decoration: none;
        transition: color 0.2s ease;
        display: flex;
        align-items: center;
    }
    
    .toc-list a:hover {
        color: #2874f0;
    }
    
    .toc-list a::before {
        content: "▸";
        color: #2874f0;
        margin-right: 8px;
        font-size: 12px;
    }
    
    /* Content Styling */
    .terms-content h1,
    .terms-content h2,
    .terms-content h3,
    .terms-content h4,
    .terms-content h5,
    .terms-content h6 {
        color: #2874f0;
        font-weight: 600;
        margin-top: 32px;
        margin-bottom: 16px;
        padding-bottom: 8px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    .terms-content h1 {
        font-size: 24px;
        border-bottom-color: #2874f0;
    }
    
    .terms-content h2 {
        font-size: 20px;
    }
    
    .terms-content h3 {
        font-size: 18px;
    }
    
    .terms-content p {
        margin-bottom: 16px;
        text-align: justify;
        font-size: 14px;
        line-height: 1.7;
    }
    
    .terms-content ul,
    .terms-content ol {
        margin-bottom: 16px;
        padding-left: 24px;
    }
    
    .terms-content li {
        margin-bottom: 8px;
        font-size: 14px;
        line-height: 1.6;
    }
    
    .terms-content strong {
        color: #1a237e;
        font-weight: 600;
    }
    
    .terms-content a {
        color: #2874f0;
        text-decoration: none;
        border-bottom: 1px dotted #2874f0;
    }
    
    .terms-content a:hover {
        text-decoration: none;
        border-bottom-style: solid;
    }
    
    .highlight-box {
        background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
        border-left: 4px solid #ff9800;
        padding: 16px 20px;
        margin: 20px 0;
        border-radius: 0 4px 4px 0;
    }
    
    .highlight-box .highlight-title {
        font-weight: 600;
        color: #2a4d46ff;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }
    
    .highlight-box .highlight-title i {
        margin-right: 8px;
    }
    
    .info-box {
        background: linear-gradient(135deg, #e8f5e8 0%, #c8e6c9 100%);
        border-left: 4px solid #4caf50;
        padding: 16px 20px;
        margin: 20px 0;
        border-radius: 0 4px 4px 0;
    }
    
    .info-box .info-title {
        font-weight: 600;
        color: #2e7d32;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
    }
    
    .info-box .info-title i {
        margin-right: 8px;
    }
    
    .terms-footer {
        background: #f8f9fa;
        padding: 24px 32px;
        border-top: 1px solid #e9ecef;
        text-align: center;
    }
    
    .last-updated {
        color: #6c757d;
        font-size: 13px;
        font-style: italic;
    }
    
    .contact-info {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #dee2e6;
    }
    
    .contact-title {
        font-weight: 600;
        color: #495057;
        margin-bottom: 8px;
    }
    
    .contact-details {
        color: #6c757d;
        font-size: 14px;
    }
    
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: #2874f0;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(40, 116, 240, 0.3);
        transition: all 0.3s ease;
        opacity: 0;
        visibility: hidden;
    }
    
    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }
    
    .back-to-top:hover {
        background: #1e5ad6;
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
    }
    
    @media (max-width: 768px) {
        .terms-header {
            padding: 20px;
        }
        
        .terms-title {
            font-size: 24px;
        }
        
        .terms-content {
            padding: 20px;
        }
        
        .terms-footer {
            padding: 20px;
        }
    }
</style>

<!-- Breadcrumb -->


<div class="terms-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="terms-card">
                    <!-- Header -->
                    <div class="terms-header">
                        <h1 class="terms-title" style="color:#fff;">Terms and Conditions</h1>
                        <p class="terms-subtitle" style="color:#fff;">Please read these terms carefully before using our services</p>
                    </div>
                    
                    <!-- Content -->
                    <div class="terms-content">
                        <!-- Table of Contents -->

                        
                        <!-- Important Notice -->
                       <div class="info-box">
                            <div class="info-title">
                                <i class="fas fa-info-circle"></i>
                                Important Notice
                            </div>
                            <p class="mb-0">By accessing and using this website, you accept and agree to be bound by the terms and provision of this agreement. Please read these terms carefully before proceeding.</p>
                        </div>
                        
                        <!-- Dynamic Content -->
                        <div id="terms-dynamic-content">
                            {!!@$terms->content!!}
                        </div>
                        
                        <!-- Additional Information -->
                        <div class="info-box">
                            <div class="info-title">
                                <i class="fas fa-info-circle"></i>
                                Need Help?
                            </div>
                            <p class="mb-0">If you have any questions about these Terms and Conditions, please contact our customer support team. We're here to help you understand your rights and obligations.</p>
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="terms-footer">
                        <div class="last-updated">
                            Last updated: {{ date('F d, Y') }}
                        </div>
                        
               
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Back to Top Button -->
<a href="#" class="back-to-top" id="backToTop">
    <i class="fas fa-chevron-up"></i>
</a>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Back to top functionality
    const backToTop = document.getElementById('backToTop');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }
    });
    
    backToTop.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Smooth scrolling for table of contents links
    document.querySelectorAll('.toc-list a').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add IDs to headings for navigation (if not already present)
    const headings = document.querySelectorAll('.terms-content h1, .terms-content h2, .terms-content h3');
    const commonSections = [
        'acceptance', 'services', 'account', 'privacy', 'prohibited', 
        'intellectual', 'limitation', 'termination', 'governing', 'contact'
    ];
    
    headings.forEach(function(heading, index) {
        if (!heading.id && commonSections[index]) {
            heading.id = commonSections[index];
        }
    });
});
</script>
@endsection