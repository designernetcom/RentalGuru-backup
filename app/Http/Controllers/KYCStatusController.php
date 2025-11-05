<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KYCSubmission;

class KYCStatusController extends Controller
{
    public function trackStatus(Request $request)
    {
        $referenceId = $request->get('ref');
        
        if (!$referenceId) {
            return redirect()->back()->with('error', 'Reference ID is required');
        }

        $kycSubmission = KYCSubmission::where('reference_id', $referenceId)->first();

        if (!$kycSubmission) {
            return redirect()->back()->with('error', 'Invalid Reference ID');
        }

        return view('kyc.status', compact('kycSubmission'));
    }

    public function updateStatus(Request $request, $id)
    {
        $kycSubmission = KYCSubmission::findOrFail($id);
        
        $kycSubmission->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'verified_at' => $request->status === 'approved' ? now() : null,
        ]);

        // Send status update email to customer
        if ($request->status === 'approved') {
            Mail::to($kycSubmission->email)->send(new KYCApprovedMail($kycSubmission));
        } elseif ($request->status === 'rejected') {
            Mail::to($kycSubmission->email)->send(new KYCRejectedMail($kycSubmission));
        }

        return response()->json(['success' => true, 'message' => 'Status updated successfully']);
    }
}
