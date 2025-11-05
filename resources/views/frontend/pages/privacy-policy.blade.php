@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Terms and Conditions
@endsection

@section('content')

<!-- Privacy & Rental Policy Section -->
 <section class="policy-section">
        <h2 class="section-title">Privacy & Rental Policy</h2>
        <p class="section-subtitle">Your trust and security are our top priorities</p>
        
        <div class="policy-container">
            <!-- Privacy Policy Card -->
            <div class="policy-card privacy">
                <div class="card-content">
                    <h3>
                        <!-- <span class="icon privacy-icon">🔒</span> -->
                        Privacy Policy
                    </h3>
                    
                    <p class="policy-intro">At Rental guru furniture.com, we respect your privacy and are committed to protecting your personal information. This Privacy Policy outlines how we collect, use, and protect your data.</p>
                    
                    <h4 class="policy-section-title">Information We Collect:</h4>
                    <ul>
                        <li>Full name, contact details, and address</li>
                        <li>Government-issued ID for verification</li>
                        <li>Communication records related to service</li>
                        <li>To process rental agreements and deliver furniture</li>
                        <li>For billing, invoicing, and customer support</li>
                        <li>To verify identity and prevent fraud</li>
                    </ul>
                    
                    <div class="data-protection-note">
                        <h4 class="policy-section-title" style="margin-top: 0;">Data Protection:</h4>
                        <p>We implement industry-standard security measures to protect your data. We do not sell or share your information with third parties, except:</p>
                        <ul style="margin-top: 12px;">
                            <li>To comply with legal obligations</li>
                            <li>With service partners (e.g., delivery agents) strictly for service purposes</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Rental Policy Card -->
            <div class="policy-card rental">
                <div class="card-content">
                    <h3>
                        <!-- <span class="icon rental-icon">📋</span> -->
                        Rental Policy
                    </h3>
                    
                    <h4 class="policy-section-title">Rental Agreement:</h4>
                    <ul>
                        <li>All customers must sign a rental agreement for the flat before delivery.</li>
                        <li>Valid ID proof and address proof are mandatory.</li>
                    </ul>
                    
                    <div class="legal-warning">
                        <h4 class="policy-section-title" style="margin-top: 0;">Legal Action:</h4>
                        <ul style="margin-top: 12px;">
                            <li>If furniture is not returned, relocated without permission, or misused, legal action will be initiated.</li>
                            <li>Late payments may attract penalties and legal recovery processes.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

 <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            /* font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif; */
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            padding: 20px;
        }

        .policy-section {
            max-width: 1200px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .section-title {
            text-align: center;
            font-size: 2.8rem;
            color: #1a1a2e;
            margin-bottom: 20px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 50px;
            font-weight: 400;
        }

        .policy-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 40px;
        }

        .policy-card {
            background: white;
            border-radius: 20px;
            padding: 45px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .policy-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        }

        .policy-card.rental::before {
            background: linear-gradient(90deg, #f093fb 0%, #f5576c 100%);
        }

        .policy-card::after {
            content: '';
            position: absolute;
            top: 20px;
            right: 20px;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border-radius: 50%;
            z-index: 0;
        }

        .policy-card.rental::after {
            background: linear-gradient(135deg, rgba(240, 147, 251, 0.1) 0%, rgba(245, 87, 108, 0.1) 100%);
        }

        .policy-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        .policy-card h3 {
            font-size: 2rem;
            color: #1a1a2e;
            margin-bottom: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .icon {
            display: inline-block;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .privacy-icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .rental-icon {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .policy-intro {
            color: black;
            line-height: 1.8;
            margin-bottom: 28px;
            font-size: 1.02rem;
            font-style: italic;
            padding-left: 15px;
            border-left: 3px solid #e9ecef;
        }

        .policy-section-title {
            font-size: 1.2rem;
            color: #1a1a2e;
            font-weight: 600;
            margin-top: 28px;
            margin-bottom: 14px;
        }

        .policy-card ul {
            list-style: none;
            margin-left: 0;
            color: #495057;
            line-height: 1.9;
        }

        .policy-card ul li {
            margin-bottom: 14px;
            padding-left: 32px;
            position: relative;
            font-size: 1rem;
        }

        .policy-card ul li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #667eea;
            font-weight: bold;
            font-size: 1.2rem;
            background: rgba(102, 126, 234, 0.1);
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            padding-top: 2px;
        }

        .policy-card.rental ul li::before {
            color: #f5576c;
            background: rgba(245, 87, 108, 0.1);
        }

        .data-protection-note {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            padding: 20px;
            border-radius: 12px;
            margin-top: 24px;
            border-left: 4px solid #667eea;
        }

        .data-protection-note p {
            color: #495057;
            line-height: 1.8;
            margin-bottom: 12px;
            font-size: 1rem;
        }

        .data-protection-note p:last-child {
            margin-bottom: 0;
        }

        .legal-warning {
            background: linear-gradient(135deg, rgba(245, 87, 108, 0.05) 0%, rgba(240, 147, 251, 0.05) 100%);
            padding: 20px;
            border-radius: 12px;
            margin-top: 24px;
            border-left: 4px solid #f5576c;
        }

        .legal-warning p {
            color: #495057;
            line-height: 1.8;
            margin-bottom: 12px;
            font-size: 1rem;
        }

        .legal-warning p:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 968px) {
            .policy-container {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .section-title {
                font-size: 2.2rem;
                margin-bottom: 15px;
            }

            .section-subtitle {
                font-size: 1rem;
                margin-bottom: 40px;
            }

            .policy-card {
                padding: 35px 30px;
            }

            .policy-card h3 {
                font-size: 1.7rem;
            }
        }

        @media (max-width: 640px) {
            .policy-section {
                padding: 40px 15px;
            }

            .section-title {
                font-size: 1.9rem;
                margin-bottom: 12px;
            }

            .section-subtitle {
                font-size: 0.95rem;
                margin-bottom: 30px;
            }

            .policy-card {
                padding: 28px 22px;
            }

            .policy-card h3 {
                font-size: 1.5rem;
            }

            .icon {
                width: 36px;
                height: 36px;
                font-size: 1.2rem;
            }

            .policy-intro,
            .policy-card ul li,
            .data-protection-note p,
            .legal-warning p {
                font-size: 0.95rem;
            }

            .policy-section-title {
                font-size: 1.1rem;
            }
        }
    </style>


@endsection