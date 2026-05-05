@component('mail::message')
# {{ __('Deposit Recorded') }}

{{ __('Hello :name,', ['name' => $member->full_name]) }}

{{ __('A deposit has been recorded to your account with the following details:') }}

@component('mail::table')
| {{ __('Field') }} | {{ __('Value') }} |
| :---------------- | :----------------- |
| {{ __('Year') }} | {{ $deposit->year }} |
| {{ __('Month') }} | {{ match ((int) $deposit->month) {
    13 => __('Yearly Payment 1'),
    14 => __('Yearly Payment 2'),
    default => \Carbon\Carbon::create(null, max(1, min(12, $deposit->month)), 1)->format('F'),
} }} |
| {{ __('Base Amount') }} | {{ number_format((float) $deposit->base_amount, 2) }} |
| {{ __('Total Amount') }} | {{ number_format((float) $deposit->total_amount, 2) }} |
| {{ __('Type') }} | {{ ucfirst($deposit->type) }} |
| {{ __('Logged At') }} | {{ optional($deposit->deposited_at)->timezone('Asia/Dhaka')->format('Y-m-d H:i') }} BST |
@endcomponent

{{ __('If you believe this was made in error, please contact the administrator.') }}

{{ __('Thank you,') }}<br>
{{ config('app.name') }}
@endcomponent
