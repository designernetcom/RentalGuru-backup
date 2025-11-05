@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Terms and Conditions
@endsection

@section('content')

<!-- Privacy & Rental Policy Section -->
  <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            padding: 20px;
        } */

        .shipping-section {
            max-width: 900px;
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

        .shipping-card {
            background: white;
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .shipping-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #56ab2f 0%, #a8e063 100%);
        }

        .shipping-card::after {
            content: '🚚';
            position: absolute;
            top: 30px;
            right: 40px;
            font-size: 80px;
            opacity: 0.08;
            z-index: 0;
        }

        .shipping-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .card-content {
            position: relative;
            z-index: 1;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .shipping-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
        }

        .card-header h3 {
            font-size: 2rem;
            color: #1a1a2e;
            font-weight: 700;
        }

        .shipping-list {
            list-style: none;
            counter-reset: shipping-counter;
        }

        .shipping-list li {
            counter-increment: shipping-counter;
            margin-bottom: 24px;
            padding-left: 55px;
            position: relative;
            color: #495057;
            line-height: 1.8;
            font-size: 1.05rem;
        }

        .shipping-list li::before {
            content: counter(shipping-counter);
            position: absolute;
            left: 0;
            top: 0;
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
            color: white;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            box-shadow: 0 4px 10px rgba(86, 171, 47, 0.2);
        }

        .shipping-list li strong {
            color: #1a1a2e;
            font-weight: 600;
        }

        .shipping-list li:last-child {
            margin-bottom: 0;
        }

        .highlight-box {
            background: linear-gradient(135deg, rgba(86, 171, 47, 0.05) 0%, rgba(168, 224, 99, 0.05) 100%);
            padding: 20px 24px;
            border-radius: 12px;
            margin-top: 30px;
            border-left: 4px solid #56ab2f;
        }

        .highlight-box p {
            color: #495057;
            line-height: 1.8;
            font-size: 1.02rem;
            margin: 0;
        }

        .highlight-box strong {
            color: #1a1a2e;
            font-weight: 600;
        }

        .warning-icon {
            display: inline-block;
            margin-right: 8px;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .shipping-section {
                padding: 40px 15px;
            }

            .section-title {
                font-size: 2.2rem;
                margin-bottom: 15px;
            }

            .section-subtitle {
                font-size: 1rem;
                margin-bottom: 40px;
            }

            .shipping-card {
                padding: 35px 28px;
            }

            .shipping-card::after {
                font-size: 60px;
                top: 20px;
                right: 20px;
            }

            .card-header {
                margin-bottom: 30px;
            }

            .shipping-icon {
                width: 45px;
                height: 45px;
                font-size: 1.4rem;
            }

            .card-header h3 {
                font-size: 1.7rem;
            }

            .shipping-list li {
                padding-left: 50px;
                font-size: 1rem;
                margin-bottom: 22px;
            }

            .shipping-list li::before {
                width: 34px;
                height: 34px;
                font-size: 1rem;
            }

            .highlight-box {
                padding: 18px 20px;
            }

            .highlight-box p {
                font-size: 0.98rem;
            }
        }

        @media (max-width: 480px) {
            .shipping-section {
                padding: 30px 12px;
            }

            .section-title {
                font-size: 1.9rem;
                margin-bottom: 12px;
            }

            .section-subtitle {
                font-size: 0.95rem;
                margin-bottom: 30px;
            }

            .shipping-card {
                padding: 28px 20px;
            }

            .card-header {
                gap: 12px;
            }

            .shipping-icon {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }

            .card-header h3 {
                font-size: 1.5rem;
            }

            .shipping-list li {
                padding-left: 45px;
                font-size: 0.95rem;
                margin-bottom: 20px;
            }

            .shipping-list li::before {
                width: 32px;
                height: 32px;
                font-size: 0.95rem;
            }

            .highlight-box {
                padding: 16px 18px;
            }

            .highlight-box p {
                font-size: 0.95rem;
            }
        }
    </style>

      <section class="shipping-section">
        <h2 class="section-title">Shipping</h2>
        <p class="section-subtitle">Fast and reliable delivery to your doorstep</p>
        
        <div class="shipping-card">
            <div class="card-content">
                <div class="card-header">
                    <span class="shipping-icon">🚚</span>
                    <h3>Delivery Information</h3>
                </div>
                
                <ol class="shipping-list">
                    <li>Products are delivered within three days after payment.</li>
                    
                    <li><strong>Delivery Charges:</strong> ₹99 per product handling charge at delivery.</li>
                    
                    <li><strong>Traveling Charges:</strong> Additional ₹500 for deliveries beyond 5km.</li>
                    
                    <li>If the flat is to be relocated along with rental furniture, prior intimation and a new registered rental agreement are required. Relocating the rental furniture without prior intimation will result in legal action.</li>
                </ol>
                
                <div class="highlight-box">
                    <p><span class="warning-icon">⚠️</span><strong>Important Notice:</strong> Relocating rental furniture without prior intimation and a new registered rental agreement will result in legal action.</p>
                </div>
            </div>
        </div>
    </section>

@endsection