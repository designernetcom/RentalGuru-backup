@extends('frontend.layouts.master')

@section('title')
    {{$settings->site_name}} || {{ $product->name }}
@endsection

@section('metas')
    <meta property="og:title" content="{{ $product->name }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ asset($product->thumb_image) }}" />
@endsection

@section('content')
    <!-- Ultra Modern E-commerce Design - RentoMojo & Amazon Inspired -->
    <style>
        :root {
            --primary: #ff6600;
            --primary-dark: #e55a00;
            --primary-light: #ff8533;
            --secondary: #232f3e;
            --success: #00897b;
            --warning: #ff9800;
            --danger: #f44336;
            --info: #2196f3;
            --text-primary: #0f1111;
            --text-secondary: #565959;
            --text-muted: #999;
            --border: #e0e0e0;
            --bg-light: #f8f9fa;
            --bg-white: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1);
            --shadow-lg: 0 8px 25px rgba(0,0,0,0.15);
            --shadow-xl: 0 20px 25px rgba(0,0,0,0.25);
            --radius-sm: 4px;
            --radius-md: 8px;
            --radius-lg: 12px;
            --radius-xl: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
        }

        /* Container & Layout */
        .product-wrapper {
            min-height: 100vh;
            background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
            padding: 2rem 0;
        }

        .breadcrumb-nav {
            background: none;
            padding: 0;
            margin-bottom: 2rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        .breadcrumb-nav a {
            color: var(--primary);
            text-decoration: none;
            transition: var(--transition);
        }

        .breadcrumb-nav a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Main Product Card */
        .product-showcase {
            background: var(--bg-white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 3rem;
            border: 1px solid rgba(0,0,0,0.05);
        }

        /* Enhanced Image Gallery */
        .image-gallery {
            position: relative;
            background: var(--bg-white);
            padding: 2rem;
            border-right: 1px solid var(--border);
        }

        .main-image-container {
            position: relative;
            margin-bottom: 1.5rem;
            border-radius: var(--radius-md);
            overflow: hidden;
            cursor: zoom-in;
            background: var(--bg-light);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .main-image-container:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-2px);
        }

        .main-product-image {
            width: 100%;
            height: 500px;
            object-fit: contain;
            transition: transform 0.5s ease;
            background: white;
        }

        .main-product-image:hover {
            transform: scale(1.05);
        }

        .image-overlay {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 0.5rem;
            border-radius: var(--radius-sm);
            font-size: 0.8rem;
            opacity: 0;
            transition: var(--transition);
        }

        .main-image-container:hover .image-overlay {
            opacity: 1;
        }

        .fullscreen-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255,255,255,0.9);
            border: none;
            padding: 0.75rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-sm);
        }

        .fullscreen-btn:hover {
            background: white;
            transform: scale(1.1);
        }

        /* Thumbnail Gallery */
        .thumbnail-gallery {
            display: flex;
            gap: 0.75rem;
            overflow-x: auto;
            padding: 0.5rem 0;
            scrollbar-width: thin;
            scrollbar-color: var(--border) transparent;
        }

        .thumbnail-gallery::-webkit-scrollbar {
            height: 6px;
        }

        .thumbnail-gallery::-webkit-scrollbar-track {
            background: var(--bg-light);
        }

        .thumbnail-gallery::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: var(--radius-sm);
        }

        .thumbnail-item {
            flex-shrink: 0;
            width: 80px;
            height: 80px;
            border-radius: var(--radius-sm);
            overflow: hidden;
            cursor: pointer;
            border: 3px solid transparent;
            transition: var(--transition);
            position: relative;
        }

        .thumbnail-item::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.3);
            opacity: 0;
            transition: var(--transition);
        }

        .thumbnail-item:hover::after {
            opacity: 1;
        }

        .thumbnail-item.active {
            border-color: var(--primary);
            transform: scale(1.05);
            box-shadow: var(--shadow-md);
        }

        .thumbnail-item.active::after {
            opacity: 0;
        }

        .thumbnail-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Badges */
        .product-badges {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            z-index: 10;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .badge {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-xl);
            font-size: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            box-shadow: var(--shadow-md);
            backdrop-filter: blur(10px);
            animation: slideInLeft 0.5s ease;
        }

        @keyframes slideInLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .badge-bestseller { background: linear-gradient(135deg, #4caf50, #2e7d32); }
        .badge-new { background: linear-gradient(135deg, #2196f3, #1976d2); }
        .badge-featured { background: linear-gradient(135deg, #9c27b0, #7b1fa2); }
        .badge-discount { background: linear-gradient(135deg, #f44336, #d32f2f); }

        /* Product Info Section */
        .product-info {
            padding: 2rem;
            position: sticky;
            top: 20px;
            max-height: calc(100vh - 40px);
            overflow-y: auto;
        }

        .product-info::-webkit-scrollbar {
            width: 6px;
        }

        .product-info::-webkit-scrollbar-track {
            background: var(--bg-light);
        }

        .product-info::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: var(--radius-sm);
        }

        .brand-link {
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 1rem;
            background: rgba(255, 102, 0, 0.1);
            border-radius: var(--radius-xl);
            transition: var(--transition);
        }

        .brand-link:hover {
            background: rgba(255, 102, 0, 0.15);
            transform: translateX(5px);
        }

        .product-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 1rem;
            line-height: 1.3;
            background: linear-gradient(135deg, var(--text-primary), var(--text-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: fadeInUp 0.6s ease;
        }

        @keyframes fadeInUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Rating Section */
        .rating-container {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            animation: fadeInLeft 0.7s ease;
        }

        @keyframes fadeInLeft {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .rating-badge {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            background: linear-gradient(135deg, #4caf50, #2e7d32);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-xl);
            font-size: 0.875rem;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }

        .rating-badge::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: translateX(-100%);
            transition: transform 0.6s ease;
        }

        .rating-badge:hover::before {
            transform: translateX(100%);
        }

        .rating-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .rating-link:hover {
            text-decoration: underline;
        }

        /* Stock Status */
        .stock-status {
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .stock-available { color: var(--success); }
        .stock-limited { color: var(--warning); }
        .stock-out { color: var(--danger); }

        /* Price Section */
        .price-container {
            background: linear-gradient(135deg, rgba(255,102,0,0.02), rgba(255,102,0,0.05));
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(255,102,0,0.1);
            position: relative;
            animation: slideInRight 0.8s ease;
        }

        @keyframes slideInRight {
            from { transform: translateX(20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .price-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            border-radius: var(--radius-sm) var(--radius-sm) 0 0;
        }

        .price-main {
            font-size: 2.25rem;
            font-weight: 700;
            color: #b12704;
            margin-bottom: 0.5rem;
            text-shadow: 0 1px 2px rgba(177, 39, 4, 0.1);
        }

        .price-original {
            font-size: 1.25rem;
            color: var(--text-secondary);
            text-decoration: line-through;
            margin-right: 1rem;
        }

        .price-savings {
            color: var(--success);
            font-weight: 600;
            background: rgba(0, 137, 123, 0.1);
            padding: 0.4rem 0.8rem;
            border-radius: var(--radius-xl);
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            margin-top: 0.75rem;
            border: 1px solid rgba(0, 137, 123, 0.2);
        }

        /* Rental Options */
        .rental-section {
            background: linear-gradient(135deg, var(--bg-light), rgba(248, 249, 250, 0.5));
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-sm);
            position: relative;
        }

        .rental-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        }

        .rental-title {
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-primary);
        }

        .rental-option {
            background: white;
            border: 2px solid var(--border);
            border-radius: var(--radius-md);
            padding: 1.25rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .rental-option::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,102,0,0.1), transparent);
            transition: left 0.3s ease;
        }

        .rental-option:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .rental-option:hover::before {
            left: 100%;
        }

        .rental-option.selected {
            border-color: var(--primary);
            background: linear-gradient(135deg, #fff3e0, rgba(255, 243, 224, 0.7));
            box-shadow: 0 0 0 1px var(--primary), var(--shadow-md);
            transform: scale(1.02);
        }

        .rental-option.selected::after {
            content: '✓';
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            color: var(--primary);
            background: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 0.875rem;
            box-shadow: var(--shadow-sm);
        }

        .rental-price {
            font-weight: 700;
            color: var(--primary);
            font-size: 1.125rem;
        }

        .rental-term {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Trust Badges */
        .trust-section {
            margin-bottom: 2rem;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .trust-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .trust-badge {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            background: linear-gradient(135deg, rgba(76, 175, 80, 0.1), rgba(46, 125, 50, 0.05));
            color: var(--success);
            padding: 0.5rem 1rem;
            border-radius: var(--radius-xl);
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid rgba(76, 175, 80, 0.2);
            transition: var(--transition);
        }

        .trust-badge:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        /* Product Features */
        .features-list {
            margin-bottom: 2rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            color: var(--text-secondary);
            font-size: 0.95rem;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(224, 224, 224, 0.3);
            transition: var(--transition);
        }

        .feature-item:hover {
            color: var(--text-primary);
            transform: translateX(5px);
        }

        .feature-item:last-child {
            border-bottom: none;
        }

        .feature-icon {
            color: var(--success);
            font-size: 1rem;
        }

        /* Delivery Info */
        .delivery-section {
            background: linear-gradient(135deg, #e8f5e8, rgba(232, 245, 232, 0.7));
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(76, 175, 80, 0.2);
            position: relative;
        }

        .delivery-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: linear-gradient(90deg, var(--success), #2e7d32);
        }

        .delivery-title {
            color: var(--success);
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .delivery-options {
            display: grid;
            gap: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .delivery-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .delivery-option:hover {
            color: var(--success);
            transform: translateX(3px);
        }

        /* Action Section */
        .action-section {
            background: linear-gradient(135deg, white, rgba(248, 249, 250, 0.5));
            padding: 2rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border);
            position: relative;
            margin-bottom: 2rem;
        }

        .action-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        }

        .primary-actions {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border: none;
            padding: 1.25rem 2rem;
            border-radius: var(--radius-xl);
            font-weight: 700;
            font-size: 1.1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        .btn-primary:active::before {
            width: 300px;
            height: 300px;
        }

        .btn-secondary {
            background: rgba(255, 102, 0, 0.05);
            color: var(--primary);
            border: 2px solid var(--primary);
            padding: 1.25rem 2rem;
            border-radius: var(--radius-xl);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .btn-secondary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            transition: left 0.3s ease;
        }

        .btn-secondary span {
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        .btn-secondary:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-secondary:hover::before {
            left: 0;
        }

        .secondary-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-icon {
            padding: 1rem;
            border-radius: var(--radius-lg);
            border: 2px solid var(--border);
            background: white;
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-icon::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: var(--primary);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: all 0.3s ease;
            opacity: 0.1;
        }

        .btn-icon:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-icon:hover::before {
            width: 100px;
            height: 100px;
        }

        /* Social Share */
        .social-share {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            justify-content: center;
        }

        .share-btn {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 1rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-sm);
        }

        .share-facebook { background: #4267B2; }
        .share-twitter { background: #1DA1F2; }
        .share-whatsapp { background: #25D366; }
        .share-copy { background: var(--text-secondary); }

        .share-btn:hover {
            transform: translateY(-3px) scale(1.1);
            box-shadow: var(--shadow-lg);
        }

        /* Tabs Section */
        .tabs-section {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            margin: 3rem 0;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .tab-nav {
            background: linear-gradient(135deg, var(--bg-light), rgba(248, 249, 250, 0.5));
            border-bottom: 2px solid var(--border);
            display: flex;
            position: relative;
        }

        .tab-nav::before {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 25%;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            transition: transform 0.3s ease;
            z-index: 1;
        }

        .tab-btn {
            flex: 1;
            background: transparent;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
            color: var(--text-secondary);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .tab-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,102,0,0.05), rgba(255,102,0,0.1));
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .tab-btn.active {
            color: var(--primary);
            background: white;
            font-weight: 700;
        }

        .tab-btn:hover::before,
        .tab-btn.active::before {
            transform: translateY(0);
        }

        .tab-content {
            padding: 2rem;
            min-height: 300px;
        }

        .tab-pane {
            display: none;
            animation: fadeInUp 0.5s ease;
        }

        .tab-pane.active {
            display: block;
        }

        /* Similar Products */
        .similar-section {
            background: linear-gradient(135deg, var(--bg-light), rgba(248, 249, 250, 0.7));
            padding: 3rem 2rem;
            margin: 3rem 0;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -0.75rem;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            border-radius: 2px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .product-card-mini {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            text-align: center;
            transition: var(--transition);
            border: 1px solid var(--border);
        }

        .product-card-mini:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .product-image-mini {
            width: 100%;
            height: 180px;
            background: var(--bg-light);
            border-radius: var(--radius-md);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            font-size: 2.5rem;
        }

        .product-name-mini {
            font-size: 1rem;
            font-weight: 500;
            margin-bottom: 0.75rem;
            color: var(--text-primary);
        }

        .product-price-mini {
            color: var(--primary);
            font-weight: 700;
            font-size: 1.125rem;
        }

        /* Floating Action Button */
        .fab {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            box-shadow: var(--shadow-xl);
            cursor: pointer;
            transition: var(--transition);
            z-index: 1000;
            display: none;
        }

        .fab:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(255, 102, 0, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .product-info {
                position: static;
                max-height: none;
            }
        }

        @media (max-width: 768px) {
            .product-wrapper { padding: 1rem 0; }
            .image-gallery { border-right: none; border-bottom: 1px solid var(--border); }
            .main-product-image { height: 350px; }
            .product-title { font-size: 1.5rem; }
            .price-main { font-size: 1.875rem; }
            .secondary-actions { grid-template-columns: 1fr; }
            .fab { display: flex; align-items: center; justify-content: center; }
        }

        @media (max-width: 480px) {
            .main-product-image { height: 280px; }
            .product-title { font-size: 1.25rem; }
            .price-main { font-size: 1.625rem; }
            .btn-primary, .btn-secondary { font-size: 1rem; padding: 1rem 1.5rem; }
            .trust-badges { justify-content: center; }
            .social-share { justify-content: space-around; }
            .tab-nav { overflow-x: auto; }
            .tab-btn { white-space: nowrap; min-width: 120px; }
        }
    </style>

    <div class="product-wrapper">
        <div class="container-fluid" style="max-width: 1400px;">
            <!-- Breadcrumb -->
            <nav class="breadcrumb-nav">
                <a href="{{ route('home') }}">Home</a> > 
                <a href="#">{{ $product->category->name }}</a> > 
                <span>{{ Str::limit($product->name, 40) }}</span>
            </nav>

            <!-- Main Product Showcase -->
            <div class="product-showcase">
                <div class="row g-0">
                    <!-- Image Gallery -->
                    <div class="col-lg-6 col-xl-5">
                        <div class="image-gallery">
                            <!-- Product Badges -->
                            <div class="product-badges">
                                @if($product->product_type == 'bestseller')
                                    <span class="badge badge-bestseller">
                                        <i class="fas fa-crown"></i> Bestseller
                                    </span>
                                @endif
                                @if($product->product_type == 'new_arrival')
                                    <span class="badge badge-new">
                                        <i class="fas fa-star"></i> New
                                    </span>
                                @endif
                                @if($product->product_type == 'featured_product')
                                    <span class="badge badge-featured">
                                        <i class="fas fa-fire"></i> Featured
                                    </span>
                                @endif
                                @if(checkDiscount($product))
                                    <span class="badge badge-discount">
                                        <i class="fas fa-percent"></i> {{ calculateDiscountPercent($product->price, $product->offer_price) }}% OFF
                                    </span>
                                @endif
                            </div>

                            <!-- Main Image -->
                            <div class="main-image-container" onclick="openFullscreen()">
                                <button class="fullscreen-btn" title="View Fullscreen">
                                    <i class="fas fa-expand"></i>
                                </button>
                                
                                <div class="image-overlay">
                                    <i class="fas fa-search-plus"></i> Click to zoom
                                </div>

                                @if ($product->video_link)
                                    <a class="venobox" data-autoplay="true" data-vbtype="video"
                                        href="{{ $product->video_link }}" 
                                        style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 15; background: rgba(0,0,0,0.8); width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; box-shadow: 0 8px 25px rgba(0,0,0,0.3);">
                                        <i class="fas fa-play"></i>
                                    </a>
                                @endif

                                <img id="mainImage" class="main-product-image" 
                                     src="{{ asset($product->thumb_image) }}" 
                                     alt="{{ $product->name }}" 
                                     loading="lazy">
                            </div>

                            <!-- Thumbnail Gallery -->
                            @if($product->productImageGalleries->count() > 0)
                            <div class="thumbnail-gallery">
                                <div class="thumbnail-item active" onclick="changeMainImage('{{ asset($product->thumb_image) }}', this)">
                                    <img src="{{ asset($product->thumb_image) }}" alt="thumbnail">
                                </div>
                                @foreach ($product->productImageGalleries as $productImage)
                                    <div class="thumbnail-item" onclick="changeMainImage('{{ asset($productImage->image) }}', this)">
                                        <img src="{{ asset($productImage->image) }}" alt="thumbnail">
                                    </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Product Info -->
                    <div class="col-lg-6 col-xl-7">
                        <div class="product-info">
                            <!-- Brand -->
                            <a href="#" class="brand-link">
                                <i class="fas fa-store"></i>
                                {{ $product->brand->name }}
                            </a>

                            <!-- Product Title -->
                            <h1 class="product-title">{{ $product->name }}</h1>

                            <!-- Rating & Reviews -->
                            @php
                                $avgRating = $product->reviews()->avg('rating');
                                $reviewCount = $product->reviews()->count();
                            @endphp
                            @if($reviewCount > 0)
                            <div class="rating-container">
                                <div class="rating-badge">
                                    <span>{{ number_format($avgRating, 1) }}</span>
                                    <i class="fas fa-star"></i>
                                </div>
                                <a href="#reviews" class="rating-link">{{ number_format($reviewCount) }} ratings & reviews</a>
                            </div>
                            @endif

                            <!-- Stock Status -->
                            <div class="stock-status">
                                @if($product->qty > 10 || $product->rent_qty > 10)
                                    <span class="stock-available">
                                        <i class="fas fa-check-circle"></i> In Stock
                                    </span>
                                @elseif($product->qty > 0 || $product->rent_qty > 0)
                                    <span class="stock-limited">
                                        <i class="fas fa-exclamation-triangle"></i> Only {{ $product->qty + $product->rent_qty }} left
                                    </span>
                                @else
                                    <span class="stock-out">
                                        <i class="fas fa-times-circle"></i> Currently unavailable
                                    </span>
                                @endif
                            </div>

                            <!-- Price Section -->
                            <div class="price-container">
                                @if ($product->is_rentable && ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months))
                                    <div class="price-main">
                                        ₹{{ number_format($product->rent_price_1_month) }}<span style="font-size: 1rem; font-weight: 400;">/month</span>
                                    </div>
                                @else
                                    @if (checkDiscount($product))
                                        <div class="price-main">₹{{ number_format($product->offer_price) }}</div>
                                        <div style="margin: 0.75rem 0;">
                                            <span class="price-original">₹{{ number_format($product->price) }}</span>
                                            <div class="price-savings">
                                                <i class="fas fa-tags"></i>
                                                You Save: ₹{{ number_format($product->price - $product->offer_price) }} ({{ round((($product->price - $product->offer_price) / $product->price) * 100) }}% off)
                                            </div>
                                        </div>
                                    @else
                                        <div class="price-main">₹{{ number_format($product->price) }}</div>
                                    @endif
                                @endif
                            </div>

                            <!-- Rental Options -->
                            @if ($product->is_rentable && ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months))
                                <div class="rental-section">
                                    <h6 class="rental-title">Choose Rental Duration:</h6>
                                    @if ($product->rent_price_1_month)
                                        <div class="rental-option selected" data-duration="1_month" data-price="{{ $product->rent_price_1_month }}">
                                            <div>
                                                <div class="rental-price">₹{{ number_format($product->rent_price_1_month) }}/month</div>
                                                <div class="rental-term">Perfect for short-term needs</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($product->rent_price_6_months)
                                        <div class="rental-option" data-duration="6_months" data-price="{{ $product->rent_price_6_months }}">
                                            <div>
                                                <div class="rental-price">₹{{ number_format($product->rent_price_6_months) }}/6 months</div>
                                                <div class="rental-term">Popular choice - Best value</div>
                                            </div>
                                        </div>
                                    @endif
                                    @if ($product->rent_price_12_months)
                                        <div class="rental-option" data-duration="12_months" data-price="{{ $product->rent_price_12_months }}">
                                            <div>
                                                <div class="rental-price">₹{{ number_format($product->rent_price_12_months) }}/year</div>
                                                <div class="rental-term">Maximum savings guaranteed</div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Trust Badges -->
                            <div class="trust-section">
                                <div class="trust-badges">
                                    <div class="trust-badge">
                                        <i class="fas fa-shield-alt"></i> 1 Year Warranty
                                    </div>
                                    <div class="trust-badge">
                                        <i class="fas fa-truck"></i> Free Delivery
                                    </div>
                                    <div class="trust-badge">
                                        <i class="fas fa-undo"></i> Easy Returns
                                    </div>
                                    @if($product->is_rentable)
                                    <div class="trust-badge">
                                        <i class="fas fa-tools"></i> Free Setup
                                    </div>
                                    @endif
                                    <div class="trust-badge">
                                        <i class="fas fa-certificate"></i> Genuine Product
                                    </div>
                                </div>

                                <!-- Product Features -->
                                <div class="features-list">
                                    @if($product->short_description)
                                        <div style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 1.5rem; padding: 1.25rem; background: rgba(248, 249, 250, 0.7); border-radius: var(--radius-lg); border-left: 4px solid var(--primary);">
                                            {!! $product->short_description !!}
                                        </div>
                                    @endif

                                    <div class="feature-item">
                                        <i class="fas fa-lock feature-icon"></i>
                                        <span>100% Secure Payment</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="fas fa-headset feature-icon"></i>
                                        <span>24/7 Customer Support</span>
                                    </div>
                                    @if($product->is_rentable)
                                    <div class="feature-item">
                                        <i class="fas fa-calendar-check feature-icon"></i>
                                        <span>Flexible Rental Terms</span>
                                    </div>
                                    <div class="feature-item">
                                        <i class="fas fa-wrench feature-icon"></i>
                                        <span>Free Maintenance Included</span>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Delivery Info -->
                            <div class="delivery-section">
                                <h6 class="delivery-title">
                                    <i class="fas fa-shipping-fast"></i> Delivery Information
                                </h6>
                                <div class="delivery-options">
                                    <div class="delivery-option">
                                        <i class="fas fa-truck" style="color: var(--success);"></i>
                                        Free delivery in 2-4 business days
                                    </div>
                                    <div class="delivery-option">
                                        <i class="fas fa-bolt" style="color: var(--warning);"></i>
                                        Express delivery available (charges apply)
                                    </div>
                                    <div class="delivery-option">
                                        <i class="fas fa-money-bill-wave" style="color: var(--info);"></i>
                                        Cash on delivery available
                                    </div>
                                </div>
                            </div>

                            <!-- Action Section -->
                            @if($product->qty > 0 || $product->rent_qty > 0)
                            <div class="action-section">
                                <form class="shopping-cart-form">
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    
                                    @if ($product->is_rentable && ($product->rent_price_1_month || $product->rent_price_6_months || $product->rent_price_12_months))
                                        <input type="hidden" name="rent_duration" value="1_month" id="selected_duration">
                                    @else
                                        <input type="hidden" name="rent_duration" value="buy">
                                    @endif

                                    @foreach ($product->variants as $variant)
                                        @if ($variant->status != 0)
                                            <select name="variants_items[]" style="display: none;">
                                                @foreach ($variant->productVariantItems as $variantItem)
                                                    @if ($variantItem->status != 0)
                                                        <option value="{{ $variantItem->id }}" {{ $variantItem->is_default == 1 ? 'selected' : '' }}>
                                                            {{ $variantItem->name }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        @endif
                                    @endforeach

                                    <div class="primary-actions">
                                        <button type="submit" class="btn-primary add_cart">
                                            <i class="fas fa-{{ $product->is_rentable ? 'home' : 'shopping-cart' }} me-2"></i>
                                            {{ $product->is_rentable ? 'Rent Now' : 'Add to Cart' }}
                                        </button>
                                        <button type="button" class="btn-secondary" onclick="window.location.href='{{route('cart-details')}}'">
                                            <span><i class="fas fa-shopping-bag me-2"></i>View Cart</span>
                                        </button>
                                    </div>
                                </form>

                                <div class="secondary-actions">
                                    <button type="button" class="btn-icon add_to_wishlist" data-id="{{ $product->id }}">
                                        <i class="far fa-heart"></i> Save for Later
                                    </button>
                                    <button type="button" class="btn-icon" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        <i class="fas fa-envelope"></i> Contact Seller
                                    </button>
                                </div>

                                <!-- Social Share -->
                                <div class="social-share">
                                    <button class="share-btn share-facebook" onclick="shareProduct('facebook')" title="Share on Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </button>
                                    <button class="share-btn share-twitter" onclick="shareProduct('twitter')" title="Share on Twitter">
                                        <i class="fab fa-twitter"></i>
                                    </button>
                                    <button class="share-btn share-whatsapp" onclick="shareProduct('whatsapp')" title="Share on WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                    </button>
                                    <button class="share-btn share-copy" onclick="copyProductLink()" title="Copy Link">
                                        <i class="fas fa-link"></i>
                                    </button>
                                </div>
                            </div>
                            @else
                            <div class="action-section">
                                <div style="background: linear-gradient(135deg, #fff3e0, #ffcc80); color: #e65100; padding: 1.5rem; border-radius: var(--radius-lg); text-align: center; margin-bottom: 2rem; border: 1px solid rgba(230, 81, 0, 0.2);">
                                    <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                                    <div style="font-weight: 600; margin-bottom: 0.5rem;">Out of Stock</div>
                                    <div style="font-size: 0.9rem;">This product is currently unavailable</div>
                                </div>
                                
                                <div class="secondary-actions">
                                    <button type="button" class="btn-icon add_to_wishlist" data-id="{{ $product->id }}">
                                        <i class="far fa-heart"></i> Save for Later
                                    </button>
                                    <button type="button" class="btn-icon" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                        <i class="far fa-bell"></i> Notify When Available
                                    </button>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Tabs Section -->
            <div class="tabs-section">
                <div class="tab-nav" data-active="1">
                    <button class="tab-btn active" onclick="showTab('description', this, 1)">
                        <i class="fas fa-file-alt me-2"></i>Description
                    </button>
                    <button class="tab-btn" onclick="showTab('specifications', this, 2)">
                        <i class="fas fa-list me-2"></i>Specifications
                    </button>
                    <button class="tab-btn" onclick="showTab('vendor', this, 3)">
                        <i class="fas fa-store me-2"></i>Seller Info
                    </button>
                    <button class="tab-btn" onclick="showTab('reviews', this, 4)">
                        <i class="fas fa-star me-2"></i>Reviews ({{ $product->reviews->count() }})
                    </button>
                </div>

                <div class="tab-content">
                    <!-- Description Tab -->
                    <div id="description" class="tab-pane active">
                        <div style="line-height: 1.7; color: var(--text-secondary); font-size: 1rem;">
                            {!! $product->long_description !!}
                        </div>
                    </div>

                    <!-- Specifications Tab -->
                    <div id="specifications" class="tab-pane">
                        <div style="display: grid; gap: 1.5rem;">
                            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--border);">
                                <span style="font-weight: 600; color: var(--text-primary);">Brand:</span>
                                <span style="color: var(--text-secondary);">{{ $product->brand->name }}</span>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--border);">
                                <span style="font-weight: 600; color: var(--text-primary);">Category:</span>
                                <span style="color: var(--text-secondary);">{{ $product->category->name }}</span>
                            </div>
                            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--border);">
                                <span style="font-weight: 600; color: var(--text-primary);">SKU:</span>
                                <span style="color: var(--text-secondary);">{{ $product->sku }}</span>
                            </div>
                            @if($product->is_rentable)
                            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; padding: 1rem 0; border-bottom: 1px solid var(--border);">
                                <span style="font-weight: 600; color: var(--text-primary);">Available for:</span>
                                <span style="color: var(--success); font-weight: 500;">Rent & Purchase</span>
                            </div>
                            @endif
                            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem; padding: 1rem 0;">
                                <span style="font-weight: 600; color: var(--text-primary);">Condition:</span>
                                <span style="color: var(--success); font-weight: 500;">Brand New</span>
                            </div>
                        </div>
                    </div>

                    <!-- Vendor Info Tab -->
                    <div id="vendor" class="tab-pane">
                        <div style="background: var(--bg-light); border-radius: var(--radius-lg); padding: 2rem; border: 1px solid var(--border);">
                            <div class="row">
                                <div class="col-md-4">
                                    <img src="{{ asset($product->vendor->banner) }}" alt="vendor" 
                                         style="width: 100%; height: 200px; object-fit: cover; border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                                </div>
                                <div class="col-md-8">
                                    <h4 style="color: var(--text-primary); margin-bottom: 0.75rem; font-weight: 600;">{{ $product->vendor->user->name }}</h4>
                                    <p style="color: var(--text-secondary); margin-bottom: 1rem; font-size: 1.1rem;">{{ $product->vendor->shop_name }}</p>
                                    
                                   
                                   
                                    
                                    <div style="display: grid; gap: 1rem; font-size: 1rem;">
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <i class="fas fa-envelope" style="color: var(--primary); width: 20px;"></i>
                                            <strong>Email:</strong> {{ $product->vendor->email }}
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <i class="fas fa-phone" style="color: var(--success); width: 20px;"></i>
                                            <strong>Phone:</strong> {{ $product->vendor->phone }}
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <i class="fas fa-map-marker-alt" style="color: var(--danger); width: 20px;"></i>
                                            <strong>Address:</strong> {{ $product->vendor->address }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($product->vendor->description)
                            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 2px solid var(--border);">
                                <h5 style="color: var(--text-primary); margin-bottom: 1rem; font-weight: 600;">
                                    <i class="fas fa-info-circle me-2"></i>About this Seller
                                </h5>
                                <div style="color: var(--text-secondary); line-height: 1.6; font-size: 1rem;">
                                    {!! $product->vendor->description !!}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Reviews Tab -->
                    <div id="reviews" class="tab-pane">
                        <div class="row">
                            <div class="col-lg-8">
                                @if($product->reviews->count() > 0)
                                    @foreach ($product->reviews as $review)
                                        <div style="background: var(--bg-white); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: var(--shadow-sm);">
                                            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem;">
                                                <div style="display: flex; align-items: center; gap: 0.25rem; color: #ffa500;">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $review->rating)
                                                            <i class="fas fa-star"></i>
                                                        @else
                                                            <i class="far fa-star"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <span style="font-weight: 600; color: var(--text-primary);">{{ $review->user->name }}</span>
                                                <span style="color: var(--text-muted); font-size: 0.9rem;">{{ $review->created_at->format('d M Y') }}</span>
                                            </div>
                                            <p style="color: var(--text-secondary); line-height: 1.6; margin-bottom: 1rem;">{{ $review->review }}</p>
                                            @if ($review->images)
                                                <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                                                    @foreach (json_decode($review->images, true) as $image)
                                                        <img src="{{ asset($image) }}" alt="review image" 
                                                             style="width: 100px; height: 100px; object-fit: cover; border-radius: var(--radius-md); cursor: pointer; box-shadow: var(--shadow-sm); transition: var(--transition);" 
                                                             onclick="window.open(this.src)"
                                                             onmouseover="this.style.transform='scale(1.05)'"
                                                             onmouseout="this.style.transform='scale(1)'">
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div style="text-align: center; padding: 4rem 2rem; color: var(--text-muted);">
                                        <i class="far fa-comments" style="font-size: 4rem; margin-bottom: 1.5rem; opacity: 0.3;"></i>
                                        <h5 style="margin-bottom: 1rem; color: var(--text-secondary);">No reviews yet</h5>
                                        <p style="font-size: 1.1rem;">Be the first to review this product and help others make informed decisions!</p>
                                    </div>
                                @endif
                            </div>

                            <div class="col-lg-4">
                                @auth
                                    @php
                                        $isBrought = false;
                                        $orders = \App\Models\Order::where(['user_id' => auth()->user()->id, 'order_status' => 'delivered'])->get();
                                        foreach ($orders as $key => $order) {
                                            $existItem = $order->orderProducts()->where('product_id', $product->id)->first();
                                            if ($existItem) {
                                                $isBrought = true;
                                            }
                                        }
                                    @endphp
                                    @if ($isBrought === true)
                                        <div style="background: var(--bg-light); border-radius: var(--radius-lg); padding: 2rem; border: 2px solid var(--success); position: relative; overflow: hidden;">
                                            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 4px; background: linear-gradient(90deg, var(--success), #2e7d32);"></div>
                                            
                                            <h5 style="color: var(--success); margin-bottom: 1.5rem; font-weight: 700;">
                                                <i class="fas fa-edit me-2"></i>Write a Review
                                            </h5>
                                            
                                            <form action="{{ route('user.review.create') }}" enctype="multipart/form-data" method="POST">
                                                @csrf
                                                <div style="margin-bottom: 1.5rem;">
                                                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: var(--text-primary);">Your Rating</label>
                                                    <select name="rating" style="width: 100%; padding: 1rem; border: 2px solid var(--border); border-radius: var(--radius-md); background: white; font-size: 1rem;">
                                                        <option value="">Select Rating</option>
                                                        <option value="1">⭐ 1 Star - Poor</option>
                                                        <option value="2">⭐⭐ 2 Stars - Fair</option>
                                                        <option value="3">⭐⭐⭐ 3 Stars - Good</option>
                                                        <option value="4">⭐⭐⭐⭐ 4 Stars - Very Good</option>
                                                        <option value="5">⭐⭐⭐⭐⭐ 5 Stars - Excellent</option>
                                                    </select>
                                                </div>
                                                
                                                <div style="margin-bottom: 1.5rem;">
                                                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: var(--text-primary);">Your Review</label>
                                                    <textarea name="review" rows="4" 
                                                              style="width: 100%; padding: 1rem; border: 2px solid var(--border); border-radius: var(--radius-md); resize: vertical; font-size: 1rem;" 
                                                              placeholder="Share your experience with this product..."></textarea>
                                                </div>
                                                
                                                <div style="margin-bottom: 2rem;">
                                                    <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: var(--text-primary);">Upload Images (Optional)</label>
                                                    <input type="file" name="images[]" multiple 
                                                           style="width: 100%; padding: 1rem; border: 2px solid var(--border); border-radius: var(--radius-md); background: white;" 
                                                           accept="image/*">
                                                </div>
                                                
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="vendor_id" value="{{ $product->vendor_id }}">
                                                
                                                <button type="submit" class="btn-primary" style="width: 100%; margin: 0;">
                                                    <i class="fas fa-paper-plane me-2"></i>Submit Review
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Similar Products Section -->
            <div class="similar-section">
                <h3 class="section-title">
                    <i class="fas fa-layer-group me-2"></i>
                    You May Also Like
                </h3>
                <div class="product-grid">
                    @for($i = 1; $i <= 4; $i++)
                    <div class="product-card-mini">
                        <div class="product-image-mini">
                            <i class="fas fa-image"></i>
                        </div>
                        <h6 class="product-name-mini">Similar Product {{ $i }}</h6>
                        <div class="product-price-mini">₹{{ number_format(rand(500, 2000)) }}</div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>

    <!-- Fullscreen Image Modal -->
    <div id="fullscreenModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 9999; cursor: zoom-out;" onclick="closeFullscreen()">
        <img id="fullscreenImage" style="width: 100%; height: 100%; object-fit: contain;" />
        <button style="position: absolute; top: 30px; right: 30px; background: rgba(255,255,255,0.2); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; cursor: pointer; font-size: 1.5rem; backdrop-filter: blur(10px);" onclick="closeFullscreen()">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Floating Action Button -->
    <button class="fab" onclick="document.querySelector('.action-section').scrollIntoView({behavior: 'smooth'})" title="Quick Actions">
        <i class="fas fa-shopping-cart"></i>
    </button>

    <!-- Message Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: var(--radius-lg); border: none; box-shadow: var(--shadow-xl);">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; border-radius: var(--radius-lg) var(--radius-lg) 0 0; border-bottom: none;">
                    <h5 class="modal-title" id="exampleModalLabel">
                        <i class="fas fa-comment-dots me-2"></i>Send Message to Seller
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" style="padding: 2rem;">
                    <form action="{{ route('user.send-message') }}" class="message_modal">
                        @csrf
                        <div style="margin-bottom: 1.5rem;">
                            <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: var(--text-primary);">
                                <i class="fas fa-envelope me-2"></i>Your Message
                            </label>
                            <textarea name="message" rows="5" 
                                      style="width: 100%; padding: 1rem; border: 2px solid var(--border); border-radius: var(--radius-md); resize: vertical;" 
                                      placeholder="Type your message to the seller here..."></textarea>
                            <input type="hidden" name="receiver_id" value="{{ $product->vendor->user_id }}">
                        </div>
                        <button type="submit" class="btn-primary send-button" style="width: 100%; margin: 0;">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Enhanced Product Detail JavaScript
        
        // Change main image
        function changeMainImage(imageSrc, thumbnail) {
            document.getElementById('mainImage').src = imageSrc;
            document.querySelectorAll('.thumbnail-item').forEach(t => t.classList.remove('active'));
            thumbnail.classList.add('active');
        }

        // Tab functionality with navigation indicator
        function showTab(tabId, button, index) {
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.style.display = 'none';
                pane.classList.remove('active');
            });
            
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            
            // Update tab navigation indicator
            const nav = document.querySelector('.tab-nav');
            nav.setAttribute('data-active', index);
            nav.style.setProperty('--active-tab', index - 1);
            
            document.getElementById(tabId).style.display = 'block';
            document.getElementById(tabId).classList.add('active');
            button.classList.add('active');
        }

        // Fullscreen functionality
        function openFullscreen() {
            const mainImage = document.getElementById('mainImage');
            const fullscreenModal = document.getElementById('fullscreenModal');
            const fullscreenImage = document.getElementById('fullscreenImage');
            
            fullscreenImage.src = mainImage.src;
            fullscreenModal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeFullscreen() {
            document.getElementById('fullscreenModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Social sharing
        function shareProduct(platform) {
            const url = window.location.href;
            const title = document.querySelector('.product-title').textContent;
            
            let shareUrl = '';
            
            switch(platform) {
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`;
                    break;
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`;
                    break;
                case 'whatsapp':
                    shareUrl = `https://wa.me/?text=${encodeURIComponent(title + ' - ' + url)}`;
                    break;
            }
            
            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        }

        function copyProductLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const btn = event.target.closest('.share-btn');
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i>';
                btn.style.background = 'var(--success)';
                
                setTimeout(() => {
                    btn.innerHTML = originalHTML;
                    btn.style.background = 'var(--text-secondary)';
                }, 2000);
            });
        }

        // Rental option selection
        document.querySelectorAll('.rental-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.rental-option').forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
                
                const duration = this.getAttribute('data-duration');
                const durationInput = document.getElementById('selected_duration');
                if (durationInput) {
                    durationInput.value = duration;
                }
            });
        });

        $(document).ready(function(){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Add to cart functionality
            $('.shopping-cart-form').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("cart.add-to-cart") }}',
                    data: formData,
                    beforeSend: function() {
                        $('.add_cart').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...');
                    },
                    success: function(response) {
                        $('.add_cart').prop('disabled', false).html('<i class="fas fa-{{ $product->is_rentable ? "home" : "shopping-cart" }} me-2"></i>{{ $product->is_rentable ? "Rent Now" : "Add to Cart" }}');
                        toastr.success(response.message);
                        $.ajax({
                            method: 'GET',
                            url: '{{ route("cart.get-count") }}',
                            success: function(data) {
                                $('.cart_count').text(data);
                            }
                        });
                    },
                    error: function(xhr) {
                        $('.add_cart').prop('disabled', false).html('<i class="fas fa-{{ $product->is_rentable ? "home" : "shopping-cart" }} me-2"></i>{{ $product->is_rentable ? "Rent Now" : "Add to Cart" }}');
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });

            // Wishlist functionality
            $('.add_to_wishlist').on('click', function(e) {
                e.preventDefault();
                let productId = $(this).data('id');
                let $button = $(this);
                
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.wishlist.store") }}',
                    data: { product_id: productId, _token: "{{ csrf_token() }}" },
                    beforeSend: function() {
                        $button.html('<i class="fas fa-spinner fa-spin"></i> Adding...');
                    },
                    success: function(response) {
                        $button.html('<i class="fas fa-heart"></i> Added to Wishlist');
                        $button.addClass('btn-wishlist-added');
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        $button.html('<i class="far fa-heart"></i> Save for Later');
                        toastr.error(xhr.responseJSON.message);
                    }
                });
            });

            // Message functionality
            $('.message_modal').on('submit', function(e) {
                e.preventDefault();
                let formData = $(this).serialize();
                $.ajax({
                    method: 'POST',
                    url: '{{ route("user.send-message") }}',
                    data: formData,
                    beforeSend: function() {
                        $('.send-button').html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...');
                        $('.send-button').prop('disabled', true);
                    },
                    success: function(response) {
                        $('textarea[name="message"]').val('');
                        $('.modal-body').append('<div class="alert alert-success mt-3 text-center" style="border-radius: var(--radius-md);"><a href="{{ route("user.messages.index") }}" class="text-decoration-none"><i class="fas fa-comments me-2"></i>Message sent! Click here to go to messenger</a></div>');
                        toastr.success(response.message);
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message);
                    },
                    complete: function() {
                        $('.send-button').html('<i class="fas fa-paper-plane me-2"></i>Send Message');
                        $('.send-button').prop('disabled', false);
                    }
                });
            });

            // Smooth scroll for rating link
            $('a[href="#reviews"]').click(function(e) {
                e.preventDefault();
                showTab('reviews', document.querySelectorAll('.tab-btn')[3], 4);
                $('html, body').animate({
                    scrollTop: $('.tabs-section').offset().top - 100
                }, 500);
            });

            // Keyboard navigation
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeFullscreen();
                }
            });
        });

        // Enhanced wishlist styling
        const wishlistStyles = document.createElement('style');
        wishlistStyles.textContent = `
            .btn-wishlist-added {
                background: linear-gradient(135deg, var(--danger), #d32f2f) !important;
                color: white !important;
                border-color: var(--danger) !important;
                transform: scale(1.05) !important;
                position: relative;
            }
            
            .btn-wishlist-added::after {
                content: '♥';
                position: absolute;
                top: -5px;
                right: -5px;
                background: #ff1744;
                color: white;
                width: 18px;
                height: 18px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 0.7rem;
                animation: heartBeat 1s infinite;
            }
            
            @keyframes heartBeat {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.2); }
            }
        `;
        document.head.appendChild(wishlistStyles);
    </script>
@endpush