<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceScan;
use App\Models\EventRegistration;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function index()
    {
        return view('scanner.index');
    }

    public function check(Request $request)
    {
        $request->validate(['qr_token' => ['required', 'string']]);
        $scanValue = $this->normalizeScanValue($request->qr_token);
        $registration = EventRegistration::where('qr_token', $scanValue)
            ->orWhere('registration_no', $scanValue)
            ->first();

        if (!$registration || (!auth()->user()->isSuperAdmin() && $registration->company_id !== auth()->user()->company_id)) {
            AttendanceScan::create(['scanned_at' => now(), 'scanned_by' => auth()->id(), 'scan_status' => 'invalid', 'remarks' => 'Invalid QR or registration ID']);
            return back()->with('error', 'Invalid QR code.');
        }

        if ($registration->checked_in_at) {
            $status = 'duplicate';
            $message = 'Already checked in at '.$registration->checked_in_at->format('d M Y h:i A').'.';
        } else {
            $registration->update(['checked_in_at' => now(), 'checked_in_by' => auth()->id()]);
            $status = 'valid';
            $message = 'Check-in successful for '.$registration->registration_no.'.';
        }

        AttendanceScan::create([
            'event_registration_id' => $registration->id,
            'event_id' => $registration->event_id,
            'company_id' => $registration->company_id,
            'scanned_by' => auth()->id(),
            'scanned_at' => now(),
            'scan_status' => $status,
        ]);

        return back()->with($status === 'valid' ? 'success' : 'warning', $message);
    }

    private function normalizeScanValue(string $value): string
    {
        $value = trim($value);

        if (preg_match('/REG-\d{8}-[A-Z0-9]+/i', $value, $matches)) {
            return strtoupper($matches[0]);
        }

        return $value;
    }
}
