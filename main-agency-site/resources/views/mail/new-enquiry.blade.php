New enquiry from the website ({{ $enquiry->source ?: 'contact page' }})

Name:     {{ $enquiry->name }}
Email:    {{ $enquiry->email }}
@if ($enquiry->company)Company:  {{ $enquiry->company }}
@endif
@if ($enquiry->country)Country:  {{ $enquiry->country }}
@endif
@if ($enquiry->phone)Phone:    {{ $enquiry->phone }}
@endif
@if ($serviceName)Service:  {{ $serviceName }}
@endif
@if ($enquiry->budget)Budget:   {{ $enquiry->budget }}
@endif

Message:
{{ $enquiry->message }}

---
Reply to this email to answer them directly. All enquiries are also in the admin panel: {{ \App\Support\Site::url('/admin') }}
