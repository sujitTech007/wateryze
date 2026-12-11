WE RECEIVED YOUR WATERYZE SERVICE REQUEST

Hello {{ $serviceRequest->name }},

Thank you for your interest in Wateryze. Our team will review your request and contact you using the details below.

BUSINESS: {{ $serviceRequest->business_name }}
SERVICE: {{ \Illuminate\Support\Str::headline($serviceRequest->service_interest) }}
REQUEST TYPE: {{ \Illuminate\Support\Str::headline($serviceRequest->request_type) }}
EMAIL: {{ $serviceRequest->email }}
PHONE: {{ $serviceRequest->phone }}
LOCATION: {{ $serviceRequest->location }}

YOUR MESSAGE
{{ $serviceRequest->message }}

Questions? Contact info@wateryze.com.

Warm regards,
The Wateryze Team
