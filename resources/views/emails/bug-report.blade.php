@component('mail::message')
<h2>{{ config('app.name') }}</h2>
<p>
    URL Reported From:<br>
    {{ $mailData['url']}}
</p>
<p>
    Reported By:<br>
    {{ $mailData['created_by_email']}}
</p>
<p>
    Feedback:<br>
    {{ $mailData['feedback']}}
</p>

@endcomponent
