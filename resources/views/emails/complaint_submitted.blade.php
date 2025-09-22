@component('mail::message')
# New Complaint Submitted

**Full Name:** {{ $complaint->full_name }}  
**Email:** {{ $complaint->email }}  
**Phone:** {{ $complaint->phone }}  
**Complaint Type:** {{ $complaint->complaint_type }}  
@if($complaint->other_issue)
**Other Issue:** {{ $complaint->other_issue }}
@endif  
**Date of Incident:** {{ $complaint->incident_date }}  
**Complaint Details:**  
{{ $complaint->complaint_details }}  

**Previously Reported:** {{ $complaint->reported_before }}  
@if($complaint->reference_number)
**Reference Number:** {{ $complaint->reference_number }}
@endif  

**Desired Outcome:**  
{{ $complaint->desired_outcome ?? 'N/A' }}

@if($supporting_file_url)
**Supporting File:** [Click to View]({{ $supporting_file_url }})
@endif

@if($supporting_image_url)
**Supporting Image:** [Click to View]({{ $supporting_image_url }})
@endif

@endcomponent
