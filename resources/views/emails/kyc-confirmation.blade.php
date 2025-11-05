<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KYC Submission Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .email-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .email-header .icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .email-body {
            padding: 30px;
        }
        .success-message {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: center;
        }
        .reference-box {
            background: #6c5ce7;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
        }
        .info-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .timeline {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .timeline h3 {
            color: #856404;
            margin-top: 0;
        }
        .timeline-step {
            display: flex;
            align-items: center;
            margin: 10px 0;
            padding: 10px;
            background: white;
            border-radius: 5px;
        }
        .step-icon {
            background: #28a745;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            font-weight: bold;
        }
        .step-pending {
            background: #6c757d;
        }
        .contact-info {
            background: #e7f3ff;
            border: 1px solid #b8daff;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .contact-info h3 {
            color: #004085;
            margin-top: 0;
        }
        .button {
            display: inline-block;
            background: #6c5ce7;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 10px 5px;
        }
        .button:hover {
            background: #5f3dc4;
            color: white;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <div class="icon">✅</div>
            <h1>KYC Submission Successful</h1>
            <p>Thank you for submitting your KYC documents</p>
        </div>
        
        <div class="email-body">
            <div class="success-message">
                <h2 style="color: #155724; margin-top: 0;">🎉 Submission Received!</h2>
                <p style="margin-bottom: 0;">Your KYC verification documents have been successfully submitted and are now under review.</p>
            </div>

            <div class="reference-box">
                <h3 style="margin: 0;">Your Reference ID</h3>
                <h2 style="margin: 10px 0; font-size: 24px;">{{ $kycSubmission->reference_id }}</h2>
                <p style="margin: 0; font-size: 14px; opacity: 0.9;">Please save this reference ID for future communications</p>
            </div>

            <div class="info-section">
                <h3>📋 Submission Summary</h3>
                <p><strong>Name:</strong> {{ $kycSubmission->full_name }}</p>
                <p><strong>Email:</strong> {{ $kycSubmission->email }}</p>
                <p><strong>Service Type:</strong> {{ ucwords(str_replace('-', ' ', $kycSubmission->service_type)) }}</p>
                <p><strong>Submitted On:</strong> {{ $kycSubmission->submitted_at->format('d M Y, h:i A') }}</p>
                <p><strong>Documents:</strong> Aadhaar Card PDF, PAN Card PDF</p>
            </div>

            <div class="timeline">
                <h3>⏱️ Verification Timeline</h3>
                <div class="timeline-step">
                    <div class="step-icon">✓</div>
                    <div>
                        <strong>Documents Submitted</strong>
                        <br><small>{{ $kycSubmission->submitted_at->format('d M Y, h:i A') }}</small>
                    </div>
                </div>
                <div class="timeline-step">
                    <div class="step-icon step-pending">2</div>
                    <div>
                        <strong>Under Review</strong>
                        <br><small>Expected: Within 24-48 hours</small>
                    </div>
                </div>
                <div class="timeline-step">
                    <div class="step-icon step-pending">3</div>
                    <div>
                        <strong>Verification Complete</strong>
                        <br><small>You'll receive an email notification</small>
                    </div>
                </div>
                <div class="timeline-step">
                    <div class="step-icon step-pending">4</div>
                    <div>
                        <strong>Access Legal Services</strong>
                        <br><small>Start using our legal document services</small>
                    </div>
                </div>
            </div>

            <div class="contact-info">
                <h3>📞 Need Help?</h3>
                <p>If you have any questions about your KYC submission or need assistance, please don't hesitate to contact us:</p>
                <ul>
                    <li><strong>Email:</strong> support@legalservices.com</li>
                    <li><strong>Phone:</strong> +91-1234567890</li>
                    <li><strong>Working Hours:</strong> Monday to Friday, 9 AM - 6 PM</li>
                </ul>
                <p><strong>Reference your ID:</strong> {{ $kycSubmission->reference_id }} in all communications</p>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ config('app.url') }}" class="button">Visit Our Website</a>
                <a href="{{ config('app.url') }}/track-kyc?ref={{ $kycSubmission->reference_id }}" class="button">Track Status</a>
            </div>

            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <p style="color: #777; font-size: 14px;">
                    This is an automated confirmation email.<br>
                    {{ config('app.name') }} - Professional Legal Services<br>
                    {{ now()->format('Y') }}
                </p>
            </div>
        </div>
    </div>
</body>
</html>