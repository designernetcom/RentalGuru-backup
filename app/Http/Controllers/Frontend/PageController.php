<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\Contact;
use App\Models\About;
use App\Models\howitworks;
use App\Models\EmailConfiguration;
use App\Models\TermsAndCondition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Mail\KYCSubmissionMail;
use App\Mail\KYCConfirmationMail;
use App\Models\KYCSubmission;

class PageController extends Controller
{
    public function about()
    {
        $about = About::first();
        return view('frontend.pages.about', compact('about'));
    }

    

     public function howitworks()
    {
        $howitworks = Howitworks::first();
        return view('frontend.pages.howitworks', compact('howitworks'));
    }

    public function termsAndCondition()
    {
        $terms = TermsAndCondition::first();
        return view('frontend.pages.terms-and-condition', compact('terms'));
    }


     public function privacyPolicy()
    {
        return view('frontend.pages.privacy-policy');
    }

       public function Shipping()
    {
        return view('frontend.pages.shipping');
    }

    public function contact()
    {
        return view('frontend.pages.contact');
    }

    public function handleContactForm(Request $request)
    {
        $request->validate([
            'name' => ['required', 'max:200'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'max:200'],
            'message' => ['required', 'max:1000']
        ]);

        $setting = EmailConfiguration::first();

        // Pass all form fields to the Contact mailable
        Mail::to($setting->email)->send(new Contact($request->subject, $request->message, $request->email, $request->name));

        return response(['status' => 'success', 'message' => 'Mail sent successfully!']);
    }

    public function handleCleaningNotification(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'sms_updates' => ['boolean'] // Optional, since it's a checkbox
        ]);

        $setting = EmailConfiguration::first();

        // Send email with cleaning service notification details
        Mail::to($setting->email)->send(new Contact(
            'Cleaning Service Notification',
            "User subscribed for cleaning service notifications. SMS updates: " . ($request->sms_updates ? 'Yes' : 'No'),
            $request->email,
            'Cleaning Service Subscriber'
        ));

        // Optionally, store the subscription in a database
        // Example: NotificationSubscription::create(['email' => $request->email, 'sms_updates' => $request->sms_updates, 'service_type' => 'cleaning']);

        return response(['status' => 'success', 'message' => 'Notification request sent successfully!']);
    }

    /**
     * Handle KYC Form Submission with Email Functionality
     */
    public function submitKYC(Request $request)
    {
        try {
            // Validate the KYC request
            $validator = Validator::make($request->all(), [
                'fullName' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:15',
                'dateOfBirth' => 'required|date',
                'address' => 'required|string|max:500',
                'aadhaarNumber' => 'required|string|size:14', // XXXX-XXXX-XXXX format
                'panNumber' => 'required|string|size:10',
                'serviceType' => 'required|string',
                'aadhaarFile' => 'required|file|mimes:pdf|max:5120', // 5MB max
                'panFile' => 'required|file|mimes:pdf|max:5120', // 5MB max
                'agreeTerms' => 'required|accepted',
                'verifyInfo' => 'required|accepted',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Generate reference ID
            $referenceId = 'KYC' . strtoupper(uniqid());

            // Store files securely
            $aadhaarPath = null;
            $panPath = null;

            if ($request->hasFile('aadhaarFile')) {
                $aadhaarFile = $request->file('aadhaarFile');
                $aadhaarFileName = $referenceId . '_aadhaar_' . time() . '.pdf';
                $aadhaarPath = $aadhaarFile->storeAs('kyc/aadhaar', $aadhaarFileName, 'local');
            }

            if ($request->hasFile('panFile')) {
                $panFile = $request->file('panFile');
                $panFileName = $referenceId . '_pan_' . time() . '.pdf';
                $panPath = $panFile->storeAs('kyc/pan', $panFileName, 'local');
            }

            // Save to database
            $kycSubmission = KYCSubmission::create([
                'reference_id' => $referenceId,
                'full_name' => $request->fullName,
                'email' => $request->email,
                'phone' => $request->phone,
                'date_of_birth' => $request->dateOfBirth,
                'address' => $request->address,
                'aadhaar_number' => $request->aadhaarNumber,
                'pan_number' => $request->panNumber,
                'service_type' => $request->serviceType,
                'aadhaar_file_path' => $aadhaarPath,
                'pan_file_path' => $panPath,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            // Send emails
            $emailSent = $this->sendKYCEmails($kycSubmission, $aadhaarPath, $panPath);

            return response()->json([
                'success' => true,
                'message' => 'KYC submitted successfully',
                'referenceId' => $referenceId,
                'emailSent' => $emailSent
            ]);

        } catch (\Exception $e) {
            \Log::error('KYC Submission Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your KYC submission',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Send KYC emails to admin and customer
     */
    private function sendKYCEmails($kycSubmission, $aadhaarPath, $panPath)
    {
        try {
            $setting = EmailConfiguration::first();
            
            // Send email to admin with KYC documents attached
            Mail::to($setting->email)->send(new KYCSubmissionMail($kycSubmission, $aadhaarPath, $panPath));

            // Send confirmation email to customer
            Mail::to($kycSubmission->email)->send(new KYCConfirmationMail($kycSubmission));

            return true;
        } catch (\Exception $e) {
            \Log::error('KYC Email sending failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Handle Legal Service Notification (similar to cleaning notification)
     */
    public function handleLegalServiceNotification(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:15'],
            'serviceType' => ['nullable', 'string'],
            'smsUpdates' => ['boolean'],
            'urgentRequests' => ['boolean'],
            'freeConsultation' => ['boolean']
        ]);

        $setting = EmailConfiguration::first();

        // Prepare notification message
        $message = "User subscribed for legal service notifications.\n\n";
        $message .= "Email: " . $request->email . "\n";
        $message .= "Phone: " . ($request->phone ?: 'Not provided') . "\n";
        $message .= "Service Type: " . ($request->serviceType ?: 'Not specified') . "\n";
        $message .= "SMS Updates: " . ($request->smsUpdates ? 'Yes' : 'No') . "\n";
        $message .= "Urgent Requests: " . ($request->urgentRequests ? 'Yes' : 'No') . "\n";
        $message .= "Free Consultation: " . ($request->freeConsultation ? 'Yes' : 'No') . "\n";

        // Send email using existing Contact mailable
        Mail::to($setting->email)->send(new Contact(
            'Legal Service Notification Request',
            $message,
            $request->email,
            'Legal Service Subscriber'
        ));

        // Optionally, store the subscription in a database
        // Example: NotificationSubscription::create([
        //     'email' => $request->email,
        //     'phone' => $request->phone,
        //     'service_type' => 'legal',
        //     'preferences' => json_encode([
        //         'sms_updates' => $request->smsUpdates,
        //         'urgent_requests' => $request->urgentRequests,
        //         'free_consultation' => $request->freeConsultation,
        //         'service_type_preference' => $request->serviceType
        //     ])
        // ]);

        return response(['status' => 'success', 'message' => 'Legal service notification request sent successfully!']);
    }

    /**
     * Track KYC Status (optional feature)
     */
    public function trackKYCStatus(Request $request)
    {
        $referenceId = $request->get('ref');
        
        if (!$referenceId) {
            return redirect()->back()->with('error', 'Reference ID is required');
        }

        $kycSubmission = KYCSubmission::where('reference_id', $referenceId)->first();

        if (!$kycSubmission) {
            return redirect()->back()->with('error', 'Invalid Reference ID');
        }

        return view('frontend.pages.kyc-status', compact('kycSubmission'));
    }

    /**
     * Download KYC Receipt (optional feature)
     */
    public function downloadKYCReceipt($referenceId)
    {
        $kycSubmission = KYCSubmission::where('reference_id', $referenceId)->first();

        if (!$kycSubmission) {
            abort(404, 'KYC submission not found');
        }

        // Generate receipt content
        $receiptContent = "KYC VERIFICATION RECEIPT\n";
        $receiptContent .= "=======================\n\n";
        $receiptContent .= "Reference ID: " . $kycSubmission->reference_id . "\n";
        $receiptContent .= "Date: " . $kycSubmission->submitted_at->format('d M Y') . "\n";
        $receiptContent .= "Time: " . $kycSubmission->submitted_at->format('h:i A') . "\n\n";
        $receiptContent .= "Customer Details:\n";
        $receiptContent .= "Name: " . $kycSubmission->full_name . "\n";
        $receiptContent .= "Email: " . $kycSubmission->email . "\n";
        $receiptContent .= "Phone: " . $kycSubmission->phone . "\n\n";
        $receiptContent .= "Documents Submitted:\n";
        $receiptContent .= "✓ Aadhaar Card (PDF)\n";
        $receiptContent .= "✓ PAN Card (PDF)\n\n";
        $receiptContent .= "Status: " . ucfirst($kycSubmission->status) . "\n\n";
        $receiptContent .= "Note: Documents have been sent for verification.\n";
        $receiptContent .= "You will be notified via email once verification is complete.\n\n";
        $receiptContent .= "Thank you for using our Legal Services!";

        return response($receiptContent)
            ->header('Content-Type', 'text/plain')
            ->header('Content-Disposition', 'attachment; filename="KYC_Receipt_' . $referenceId . '.txt"');
    }

    /**
     * Legal Services Page (if you want to add it)
     */
    public function legalServices()
    {
        return view('frontend.pages.legal-services');
    }
}