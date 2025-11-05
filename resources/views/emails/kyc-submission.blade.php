<!-- Email Template 1: resources/views/emails/kyc-submission.blade.php -->
<!-- This email is sent to admin with KYC documents -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New KYC Submission</title>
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
            background: linear-gradient(135deg, #6c5ce7 0%, #5f3dc4 100%);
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
        .info-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        .info-label {
            font-weight: bold;
            color: #6c5ce7;
            width: 40%;
        }
        .info-value {
            width: 58%;
            word-break: break-word;
        }
        .reference-id {
            background: #6c5ce7;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            margin: 20px 0;
        }
        .attachment-info {
            background: #e8f5e8;
            border: 1px solid #4caf50;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .attachment-info h3 {
            color: #4caf50;
            margin-top: 0;
        }
        .action-required {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
        }
        .action-required h3 {
            color: #856404;
            margin-top: 0;
        }
        @media (max-width: 600px) {
            .info-row {
                flex-direction: column;
            }
            .info-label, .info-value {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <div class="icon">📋</div>
            <h1>New KYC Submission Received</h1>
            <p>A new customer has submitted KYC documents for verification</p>
        </div>
        
        <div class="email-body">
            <div class="reference-id">
                Reference ID: {{ $kycSubmission->reference_id }}
            </div>
            
            <div class="info-section">
                <h3>📝 Customer Information</h3>
                <div class="info-row">
                    <span class="info-label">Full Name:</span>
                    <span class="info-value">{{ $kycSubmission->full_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value">{{ $kycSubmission->email }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Phone:</span>
                    <span class="info-value">{{ $kycSubmission->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Date of Birth:</span>
                    <span class="info-value">{{ $kycSubmission->date_of_birth->format('d M Y') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Address:</span>
                    <span class="info-value">{{ $kycSubmission->address }}</span>
                </div>
            </div>

            <div class="info-section">
                <h3>🆔 Document Information</h3>
                <div class="info-row">
                    <span class="info-label">Aadhaar Number:</span>
                    <span class="info-value">{{ $kycSubmission->aadhaar_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">PAN Number:</span>
                    <span class="info-value">{{ $kycSubmission->pan_number }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Service Required:</span>
                    <span class="info-value">{{ ucwords(str_replace('-', ' ', $kycSubmission->service_type)) }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Submitted On:</span>
                    <span class="info-value">{{ $kycSubmission->submitted_at->format('d M Y, h:i A') }}</span>
                </div>
            </div>

            <div class="attachment-info">
                <h3>📎 Attached Documents</h3>
                <ul>
                    <li><strong>Aadhaar Card:</strong> Aadhaar_{{ $kycSubmission->reference_id }}.pdf</li>
                    <li><strong>PAN Card:</strong> PAN_{{ $kycSubmission->reference_id }}.pdf</li>
                </ul>
                <p><em>Both documents are attached to this email for your review.</em></p>
            </div>

            <div class="action-required">
                <h3>⚡ Action Required</h3>
                <p>Please review the submitted documents and update the KYC status accordingly:</p>
                <ul>
                    <li>Verify document authenticity</li>
                    <li>Check information accuracy</li>
                    <li>Update status in admin panel</li>
                    <li>Send confirmation email to customer</li>
                </ul>
            </div>

            <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;">
                <p style="color: #777; font-size: 14px;">
                    This email was automatically generated by the Legal Services KYC System<br>
                    {{ config('app.name') }} - {{ now()->format('Y') }}
                </p>
            </div>
        </div>
    </div>
</body>
</html>