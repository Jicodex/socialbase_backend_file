@component('mail::message')

{{-- Logo --}}
<p style="text-align:center;">
    <img src="{{ config('app.url') }}/assets/front/img/logo.png" alt="Socialbase Logo" style="width:120px; margin-bottom:20px;">
</p>
# Hello {{ $user->name }},

Thank you for signing up for **Socialbase**!  
Please verify your email address to access your dashboard.

@component('mail::button', ['url' => $verificationUrl])
Verify Email Now
@endcomponent

If you did not create an account, no action is required.

Thanks,<br>
**Socialbase Team**
@endcomponent
