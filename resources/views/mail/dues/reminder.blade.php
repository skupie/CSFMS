@component('mail::message')
# {{ __('Monthly Due Reminder') }}

{{ __('Hello :name,', ['name' => $member->full_name]) }}

{{ __('The following months currently show outstanding dues as of :date.', ['date' => now('Asia/Dhaka')->format('F Y')]) }}

@component('mail::table')
| {{ __('Year') }} | {{ __('Month') }} | {{ __('Amount') }} |
| :-------------- | :---------------- | ----------------: |
@foreach ($dueSummary['months'] as $month)
| {{ $month['year'] }} | {{ match ((int) $month['month']) {
    13 => __('Yearly Payment 1'),
    14 => __('Yearly Payment 2'),
    default => \Carbon\Carbon::create(null, max(1, min(12, $month['month'])), 1)->format('F'),
}} }} | {{ number_format((float) $month['amount'], 2) }} |
@endforeach
@endcomponent

{{ __('Total Due: :amount', ['amount' => number_format((float) $dueSummary['total'], 2)]) }}

{{ __('Please make arrangements to clear the outstanding dues at your earliest convenience.') }}

{{ __('Thank you,') }}<br>
{{ config('app.name') }}
@endcomponent
