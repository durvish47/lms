@if($certificate)

✅ Certificate Valid

Learner:
{{ $certificate->user->name }}

Course:
{{ $certificate->topic->title }}

Issued:
{{ $certificate->issued_at }}

Certificate No:
{{ $certificate->certificate_number }}

@else

❌ Certificate Not Found

@endif