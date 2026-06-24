# Event Registration + Attendance QR System

Laravel 12 application for company event registration, dynamic public forms, generated event passes, WhatsApp pass delivery placeholders, and QR-based attendance check-in.

## Installation

```bash
composer install
copy .env.example .env
C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan storage:link
C:\xampp\php\php.exe artisan migrate:fresh --seed
C:\xampp\php\php.exe artisan serve
```

The project defaults to SQLite. To use MySQL in XAMPP, update `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env`.

With XAMPP Apache, open `http://localhost/event_register/login`. The project strips the XAMPP folder prefix internally, so routes stay clean and `/public` is not needed in the URL. For `http://localhost/login`, configure Apache's document root or a virtual host to point to `C:/xampp/htdocs/event_register/public`.

## Login

Default Super Admin:

- Email: `superadmin@example.com`
- Password: `password123`

## Role Flow

- Super Admin manages companies, company admins, all events, fields, registrations, templates, and check-ins.
- Admin is assigned to one company and can manage only that company's events, fields, registrations, templates, and check-ins.
- Registrants use only the public event registration link.

## Event Registration Flow

1. Super Admin creates a company.
2. Super Admin creates an admin for that company.
3. Super Admin or Admin creates an event.
4. Add dynamic fields under the event, including a `phone` field and optional `photo_upload`.
5. Share the public link: `/register/{company_slug}/{event_slug}`.
6. Registrant submits the form.
7. The app stores submitted JSON, uploads the photo, creates a secure QR token, generates a pass image, and calls the WhatsApp service.

## Pass Template

Each event can have a background image and JSON config at `Events > Pass`.

Default config:

```json
{
  "photo": {"x": 60, "y": 150, "width": 170, "height": 170},
  "qr": {"x": 560, "y": 140, "width": 170, "height": 170},
  "texts": [
    {"text": "{event_title}", "x": 60, "y": 70, "size": 26},
    {"text": "Name: {name}", "x": 260, "y": 175, "size": 18},
    {"text": "Reg No: {registration_no}", "x": 260, "y": 215, "size": 16},
    {"text": "Venue: {venue}", "x": 260, "y": 255, "size": 16},
    {"text": "{company_name}", "x": 60, "y": 380, "size": 16}
  ]
}
```

Dynamic field values can be printed with `{field_name}` tokens.

## WhatsApp Placeholder

Add credentials to `.env` when ready:

```env
WHATSAPP_API_URL=
WHATSAPP_API_TOKEN=
WHATSAPP_PHONE_NUMBER_ID=
```

`App\Services\WhatsAppService::sendEventPass($phone, $imagePath, $message)` logs the payload when credentials are missing. Add WhatsApp Cloud API or third-party media upload/message code inside that service.

## QR Check-in Flow

Open `QR Scanner` after login. A USB QR scanner can paste the token into the field and submit. The system:

- marks attendance when the token is valid and unused,
- reports duplicate if already checked in,
- reports invalid if the token cannot be found or belongs outside the admin company.

## Exports

Use `Leads > Export CSV` to download registrations. The export honors the selected event filter and admin company scope.
