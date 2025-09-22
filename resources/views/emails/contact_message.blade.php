@component('mail::message')
# New Contact Message

**Name:** {{ $contact->name }}  
**Email:** {{ $contact->email }}  
**Phone:** {{ $contact->phone }}  
**Subject:** {{ $contact->subject }}

---

**Message:**  
{{ $contact->message }}

@endcomponent
