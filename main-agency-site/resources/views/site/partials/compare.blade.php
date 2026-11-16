{{-- Honest, qualitative comparison. No invented numbers. --}}
@php
    $rows = [
        ['Who you talk to', 'The developer building it', 'Account manager, then a team', 'Whoever you hire', 'Your employee'],
        ['Time to start', 'Days, after a short call', 'Weeks of sales process', 'Fast, but hit and miss', 'Weeks to months of hiring'],
        ['Commitment', 'One task, a project or monthly', 'Usually a large contract', 'Per task', 'Full-time salary'],
        ['Code ownership', 'Your repository from day one', 'Check the contract', 'Varies', 'Yours'],
        ['Progress you can see', 'Demo every week', 'Status reports', 'Varies', 'Daily'],
        ['White-label for agencies', 'Yes, NDA on request', 'Sometimes', 'Rarely', 'N/A'],
    ];
@endphp
<div class="overflow-x-auto rounded-2xl border border-line bg-white" role="region" aria-label="Comparison table" tabindex="0">
    <table class="w-full min-w-[720px] border-collapse text-left text-[0.95rem]">
        <caption class="sr-only">How working with GrowmioTech compares to other ways of getting Laravel work done</caption>
        <thead>
            <tr class="border-b border-line">
                <th scope="col" class="p-4 font-semibold text-muted"></th>
                <th scope="col" class="bg-ink p-4 font-semibold text-gold-light">GrowmioTech</th>
                <th scope="col" class="p-4 font-semibold text-ink">Large outsourcing firm</th>
                <th scope="col" class="p-4 font-semibold text-ink">Freelance marketplace</th>
                <th scope="col" class="p-4 font-semibold text-ink">Local full-time hire</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr class="border-b border-line last:border-0">
                    <th scope="row" class="p-4 font-semibold text-ink">{{ $row[0] }}</th>
                    <td class="bg-gold-soft p-4 font-medium text-ink">{{ $row[1] }}</td>
                    <td class="p-4 text-muted">{{ $row[2] }}</td>
                    <td class="p-4 text-muted">{{ $row[3] }}</td>
                    <td class="p-4 text-muted">{{ $row[4] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
