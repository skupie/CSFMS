<div class="space-y-6">
    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="flex flex-col gap-4 px-6 py-8 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center gap-4">
                @if ($member->image)
                    <img
                        src="{{ asset('storage/' . $member->image) }}"
                        alt="{{ $member->full_name }}"
                        class="h-20 w-20 rounded-full object-cover"
                    >
                @else
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-indigo-100 text-xl font-semibold text-indigo-700">
                        {{ \Illuminate\Support\Str::of($member->full_name)->squish()->substr(0, 2)->upper() }}
                    </div>
                @endif

                <div>
                    <h2 class="text-xl font-semibold text-gray-900">
                        {{ $member->full_name }}
                    </h2>
                    <p class="text-sm text-gray-500">
                        {{ __('Member NID: :nid', ['nid' => $member->nid]) }}
                    </p>
                </div>
            </div>

            <div class="rounded-lg bg-indigo-50 px-4 py-3 text-sm text-indigo-700">
                <div class="font-semibold text-base">
                    {{ __('Total Shares: :share', ['share' => number_format($member->share)]) }}
                </div>
                <div class="mt-1 text-xs text-indigo-600">
                    {{ __('Each monthly deposit is based on this share count.') }}
                </div>
            </div>
        </div>

        <div class="border-t border-gray-100 px-6 py-6">
            <div class="grid gap-6 md:grid-cols-2">
                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">
                        {{ __('Contact Details') }}
                    </h3>
                    <dl class="mt-3 space-y-2 text-sm text-gray-700">
                        <div class="flex justify-between">
                            <dt class="font-medium text-gray-500">{{ __('Email') }}</dt>
                            <dd>{{ $member->email }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-gray-500">{{ __('Mobile Number') }}</dt>
                            <dd>{{ $member->mobile_number }}</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">
                        {{ __('Account Summary') }}
                    </h3>
                    <dl class="mt-3 space-y-2 text-sm text-gray-700">
                        <div class="flex justify-between">
                            <dt class="font-medium text-gray-500">{{ __('Share Count') }}</dt>
                            <dd>{{ number_format($member->share) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-gray-500">{{ __('Profile Created') }}</dt>
                            <dd>{{ optional($member->created_at)->format('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-gray-500">{{ __('Total Deposited') }}</dt>
                            <dd>{{ number_format($totalDeposited, 2) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-medium text-gray-500">{{ __('Total Due Amount') }}</dt>
                            <dd>{{ number_format($totalDue, 2) }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm ring-1 ring-gray-200 sm:rounded-lg">
        <div class="border-b border-gray-100 px-6 py-4">
            <h3 class="text-base font-semibold text-gray-900">
                {{ __('Nominee Details') }}
            </h3>
            <p class="mt-1 text-sm text-gray-500">
                {{ __('The nominated beneficiary information linked to your shares.') }}
            </p>
        </div>

        <div class="px-6 py-6">
            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                <div class="flex items-center gap-4">
                    @if ($member->nominee_photo)
                        <img
                            src="{{ asset('storage/' . $member->nominee_photo) }}"
                            alt="{{ $member->nominee_name }}"
                            class="h-20 w-20 rounded-full object-cover"
                        >
                    @else
                        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-amber-100 text-xl font-semibold text-amber-700">
                            {{ \Illuminate\Support\Str::of($member->nominee_name)->squish()->substr(0, 2)->upper() }}
                        </div>
                    @endif

                    <div>
                        <h4 class="text-lg font-semibold text-gray-900">
                            {{ $member->nominee_name }}
                        </h4>
                        <p class="text-sm text-gray-500">
                            {{ __('Nominee NID: :nid', ['nid' => $member->nominee_nid]) }}
                        </p>
                    </div>
                </div>

                <div class="rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-700">
                    {{ __('Nominee information is read-only. Please contact the administrator for updates.') }}
                </div>
            </div>
        </div>
    </div>
</div>
