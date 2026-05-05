<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $member->full_name }} - {{ __('Deposit Report') }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 18px; margin-bottom: 8px; }
        h2 { font-size: 14px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        .summary { margin-top: 12px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>{{ __('Member Deposit Report') }}</h1>
    <h2>{{ $member->full_name }}</h2>
    <p>
        {{ __('Share Count:') }} {{ number_format($member->share) }}<br>
        {{ __('Reporting Year:') }} {{ $year ?? __('All Years') }}<br>
        {{ __('Generated At:') }} {{ now()->format('Y-m-d H:i:s') }}
    </p>

    <table>
        <thead>
        <tr>
            <th>{{ __('Year') }}</th>
            <th>{{ __('Month') }}</th>
            <th>{{ __('Base Amount') }}</th>
            <th>{{ __('Total Amount') }}</th>
            <th>{{ __('Type') }}</th>
            <th>{{ __('Logged At') }}</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($deposits as $deposit)
            <tr>
                <td>{{ $deposit->year }}</td>
                <td>{{ $monthLabel((int) $deposit->month) }}</td>
                <td>{{ number_format((float) $deposit->base_amount, 2) }}</td>
                <td>{{ number_format((float) $deposit->total_amount, 2) }}</td>
                <td>{{ ucfirst($deposit->type) }}</td>
                <td>{{ optional($deposit->deposited_at)
                    ? $deposit->deposited_at->clone()->timezone('Asia/Dhaka')->format('Y-m-d H:i')
                    : null }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align: center;">
                    {{ __('No deposit records available for the selected period.') }}
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <p class="summary">
        {{ __('Grand Total:') }} {{ number_format((float) $total, 2) }}
    </p>

    @if (! empty($dueSummary['months']))
        <h2 style="margin-top: 20px;">{{ __('Outstanding Dues') }}</h2>

        <table>
            <thead>
            <tr>
                <th>{{ __('Year') }}</th>
                <th>{{ __('Month') }}</th>
                <th>{{ __('Base Amount') }}</th>
                <th>{{ __('Share Count') }}</th>
                <th>{{ __('Due Amount') }}</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($dueSummary['months'] as $due)
                <tr>
                    <td>{{ $due['year'] }}</td>
                    <td>{{ $monthLabel($due['month']) }}</td>
                    <td>{{ number_format((float) $due['base_amount'], 2) }}</td>
                    <td>{{ number_format($member->share) }}</td>
                    <td>{{ number_format((float) $due['amount'], 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <p class="summary">
            {{ __('Total Due:') }} {{ number_format((float) $dueSummary['total'], 2) }}
        </p>
    @endif
</body>
</html>
