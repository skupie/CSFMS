<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ __('All Members Summary') }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111827; }
        h1 { font-size: 18px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f4f6; }
        .section { margin-bottom: 18px; }
    </style>
</head>
<body>
    <h1>{{ __('All Members Summary') }}</h1>
    <p>{{ __('Generated At: :datetime', ['datetime' => now()->format('Y-m-d H:i:s')]) }}</p>

    <table>
        <thead>
            <tr>
                <th>{{ __('Member Name') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('NID') }}</th>
                <th>{{ __('Mobile') }}</th>
                <th>{{ __('Share Count') }}</th>
                <th>{{ __('Nominee Name') }}</th>
                <th>{{ __('Nominee NID') }}</th>
                <th>{{ __('Deposit Entries') }}</th>
                <th>{{ __('Total Deposits') }}</th>
                <th>{{ __('Due Months') }}</th>
                <th>{{ __('Total Due') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $member)
                <tr>
                    <td>{{ $member->full_name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->nid }}</td>
                    <td>{{ $member->mobile_number }}</td>
                    <td>{{ number_format($member->share) }}</td>
                    <td>{{ $member->nominee_name }}</td>
                    <td>{{ $member->nominee_nid }}</td>
                    <td>{{ $member->deposits_count }}</td>
                    <td>{{ number_format((float) ($member->total_deposited ?? 0), 2) }}</td>
                    <td>{{ collect($member->due_months ?? [])->count() }}</td>
                    <td>{{ number_format((float) ($member->due_total ?? 0), 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="section">{{ __('Outstanding Dues by Month') }}</h2>

    <table>
        <thead>
            <tr>
                <th>{{ __('Member Name') }}</th>
                <th>{{ __('Year') }}</th>
                <th>{{ __('Month') }}</th>
                <th>{{ __('Base Amount') }}</th>
                <th>{{ __('Share Count') }}</th>
                <th>{{ __('Due Amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $member)
                @foreach ($member->due_months ?? [] as $due)
                    <tr>
                        <td>{{ $member->full_name }}</td>
                        <td>{{ $due['year'] }}</td>
                        <td>{{ match ($due['month']) {
                            13 => __('Yearly Payment 1'),
                            14 => __('Yearly Payment 2'),
                            default => \Carbon\Carbon::create(null, max(1, min(12, $due['month'])), 1)->format('F'),
                        } }}</td>
                        <td>{{ number_format((float) ($due['base_amount'] ?? 0), 2) }}</td>
                        <td>{{ number_format($member->share) }}</td>
                        <td>{{ number_format((float) ($due['amount'] ?? 0), 2) }}</td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">
                        {{ __('No outstanding dues recorded.') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
