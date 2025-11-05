<?php

// 1. First, create a new Controller: app/Http/Controllers/KYCController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Mail\KYCSubmissionMail;
use App\Models\KYCSubmission;

class KYCController extends Controller
{
    public function submitKYC(Request $request)
    {
        try {
            // Validate the request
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

            // Store files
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

            // Send email with attachments
            $emailSent = $this->sendKYCEmail($kycSubmission, $aadhaarPath, $panPath);

            return response()->json([
                'success' => true,
                'message' => 'KYC submitted successfully',
                'referenceId' => $referenceId,
                'emailSent' => $emailSent
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your KYC submission',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    private function sendKYCEmail($kycSubmission, $aadhaarPath, $panPath)
    {
        try {
            // Your email address where you want to receive KYC submissions
            $adminEmail = env('ADMIN_EMAIL', 'admin@yourcompany.com');

            Mail::to($adminEmail)->send(new KYCSubmissionMail($kycSubmission, $aadhaarPath, $panPath));

            // Optional: Send confirmation email to user
            Mail::to($kycSubmission->email)->send(new KYCConfirmationMail($kycSubmission));

            return true;
        } catch (\Exception $e) {
            \Log::error('KYC Email sending failed: ' . $e->getMessage());
            return false;
        }
    }
}

// 2. Create KYC Model: app/Models/KYCSubmission.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KYCSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_id',
        'full_name',
        'email',
        'phone',
        'date_of_birth',
        'address',
        'aadhaar_number',
        'pan_number',
        'service_type',
        'aadhaar_file_path',
        'pan_file_path',
        'status',
        'submitted_at',
        'verified_at',
        'notes'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
    ];
}

// 3. Create Migration: database/migrations/xxxx_create_kyc_submissions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kyc_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_id')->unique();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->date('date_of_birth');
            $table->text('address');
            $table->string('aadhaar_number');
            $table->string('pan_number');
            $table->string('service_type');
            $table->string('aadhaar_file_path')->nullable();
            $table->string('pan_file_path')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kyc_submissions');
    }
};

// 4. Create Mail Class: app/Mail/KYCSubmissionMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class KYCSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $kycSubmission;
    private $aadhaarPath;
    private $panPath;

    public function __construct($kycSubmission, $aadhaarPath, $panPath)
    {
        $this->kycSubmission = $kycSubmission;
        $this->aadhaarPath = $aadhaarPath;
        $this->panPath = $panPath;
    }

    public function build()
    {
        $email = $this->subject('New KYC Submission - ' . $this->kycSubmission->reference_id)
                      ->view('emails.kyc-submission');

        // Attach files if they exist
        if ($this->aadhaarPath && Storage::exists($this->aadhaarPath)) {
            $email->attach(Storage::path($this->aadhaarPath), [
                'as' => 'Aadhaar_' . $this->kycSubmission->reference_id . '.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        if ($this->panPath && Storage::exists($this->panPath)) {
            $email->attach(Storage::path($this->panPath), [
                'as' => 'PAN_' . $this->kycSubmission->reference_id . '.pdf',
                'mime' => 'application/pdf',
            ]);
        }

        return $email;
    }
}

// 5. Create Mail Class: app/Mail/KYCConfirmationMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KYCConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $kycSubmission;

    public function __construct($kycSubmission)
    {
        $this->kycSubmission = $kycSubmission;
    }

    public function build()
    {
        return $this->subject('KYC Submission Confirmation - ' . $this->kycSubmission->reference_id)
                    ->view('emails.kyc-confirmation');
    }
}