@component('mail::message')
# {{ __('Password Reset OTP') }}

{{ __('Use the OTP below to reset your password:') }}

@component('mail::panel')
**{{ $otp }}**
@endcomponent

{{ __('This OTP will expire in :minutes minutes.', ['minutes' => $expiresInMinutes]) }}

{{ __('If you did not request this, you can ignore this email.') }}

{{ __('Thank you,') }}<br>
{{ config('app.name') }}
@endcomponent
