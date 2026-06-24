<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Services\EventPassService;
use App\Services\QRCodeService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicRegistrationController extends Controller
{
    public function show(string $companySlug, string $eventSlug)
    {
        $company = Company::where('slug', $companySlug)->where('status', 'active')->firstOrFail();
        $event = Event::with('fields')->where('company_id', $company->id)->where('slug', $eventSlug)->where('status', 'active')->firstOrFail();

        return view('public.register', compact('company', 'event'));
    }

    public function store(Request $request, string $companySlug, string $eventSlug, QRCodeService $qr, EventPassService $pass, WhatsAppService $whatsApp)
    {
        $company = Company::where('slug', $companySlug)->where('status', 'active')->firstOrFail();
        $event = Event::with('fields')->where('company_id', $company->id)->where('slug', $eventSlug)->where('status', 'active')->firstOrFail();

        $rules = [];
        foreach ($event->fields->where('status', 'active') as $field) {
            $rule = $field->is_required ? ['required'] : ['nullable'];
            if ($field->field_type === 'checkbox') {
                $rule[] = 'array';
            } elseif ($field->field_type === 'photo_upload') {
                $rule[] = 'image';
                $rule[] = 'max:2048';
            } else {
                $rule[] = match ($field->field_type) {
                    'email' => 'email',
                    'date' => 'date',
                    'number' => 'numeric',
                    default => 'max:1000',
                };
            }
            $rules[$field->field_name] = $rule;
            if ($field->field_type === 'checkbox') {
                $rules[$field->field_name.'.*'] = ['string', 'max:255'];
            }
        }
        $data = $request->validate($rules);
        $photoPath = null;

        foreach ($event->fields as $field) {
            if ($field->field_type === 'photo_upload' && $request->hasFile($field->field_name)) {
                $photoPath = $request->file($field->field_name)->store('registrants', 'public');
                $data[$field->field_name] = $photoPath;
            }
        }

        $registration = EventRegistration::create([
            'company_id' => $company->id,
            'event_id' => $event->id,
            'registration_no' => 'REG-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'qr_token' => Str::random(48),
            'user_photo' => $photoPath,
            'whatsapp_phone' => $data['phone'] ?? $data['whatsapp_phone'] ?? $data['mobile'] ?? 'not-provided',
            'submitted_data' => $data,
        ]);

        $qrPath = $qr->generate($registration->qr_token, $registration->registration_no);
        $passPath = $pass->generate($registration, $qrPath);
        $registration->update(['pass_image' => $passPath]);
        $whatsApp->sendEventPass($registration->whatsapp_phone, $passPath, 'Your event pass for '.$event->title);

        return redirect()->route('public.register.success', $registration->registration_no);
    }

    public function success(string $registrationNo)
    {
        return view('public.success', ['registration' => EventRegistration::with('event.company')->where('registration_no', $registrationNo)->firstOrFail()]);
    }
}
