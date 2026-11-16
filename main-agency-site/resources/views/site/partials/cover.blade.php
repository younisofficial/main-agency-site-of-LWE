{{-- Case study cover: real screenshot when we have one, otherwise an abstract illustration (not a fake screenshot). --}}
@if (! empty($case['image']))
    <img src="{{ $case['image'] }}" alt="Screenshot of the {{ $case['name'] }} website" width="{{ $case['image_w'] ?? 1200 }}" height="{{ $case['image_h'] ?? 600 }}"
         @if ($eager ?? false) fetchpriority="high" @else loading="lazy" decoding="async" @endif class="size-full object-cover object-top">
@elseif ($case['slug'] === 'waflow-hub')
    <svg viewBox="0 0 600 300" class="size-full" role="img" aria-label="Illustration: many WhatsApp numbers flowing into one inbox">
        <rect width="600" height="300" fill="#15171C"/>
        <g stroke="#F2C27D" stroke-opacity=".25" fill="none">
            @foreach ([40, 75, 110, 145, 180, 215, 250] as $y)<path d="M92 {{ $y }} C 220 {{ $y }}, 250 150, 360 150"/>@endforeach
        </g>
        @foreach ([40, 75, 110, 145, 180, 215, 250] as $i => $y)
            <circle cx="76" cy="{{ $y }}" r="11" fill="{{ $i % 3 === 0 ? '#E8A955' : '#2A2E37' }}" stroke="#E8A955" stroke-opacity=".6"/>
        @endforeach
        <rect x="360" y="70" width="190" height="160" rx="14" fill="#1D2027" stroke="#E8A955" stroke-opacity=".5"/>
        <rect x="378" y="90" width="90" height="10" rx="5" fill="#E8A955"/>
        @foreach ([120, 150, 180] as $j => $y)
            <rect x="378" y="{{ $y }}" width="{{ [140, 110, 125][$j] }}" height="18" rx="9" fill="#2A2E37"/>
            <circle cx="520" cy="{{ $y + 9 }}" r="4" fill="{{ $j === 1 ? '#5c616c' : '#F2C27D' }}"/>
        @endforeach
        <text x="378" y="218" fill="#F2C27D" font-family="Poppins, sans-serif" font-size="13">15+ numbers · 1 inbox</text>
    </svg>
@elseif ($case['slug'] === 'academy-lms')
    <svg viewBox="0 0 600 300" class="size-full" role="img" aria-label="Illustration: dashboards for students, courses, tasks and payments">
        <rect width="600" height="300" fill="#15171C"/>
        <rect x="50" y="40" width="500" height="220" rx="14" fill="#1D2027" stroke="#E8A955" stroke-opacity=".4"/>
        <rect x="50" y="40" width="120" height="220" rx="14" fill="#23262E"/>
        @foreach (['Students', 'Courses', 'Tasks', 'Payments', 'Reports'] as $k => $label)
            <text x="70" y="{{ 80 + $k * 34 }}" fill="{{ $k === 4 ? '#F2C27D' : '#9a9fa9' }}" font-family="Poppins, sans-serif" font-size="13">{{ $label }}</text>
        @endforeach
        @foreach ([[200, 120], [240, 80], [280, 140], [320, 100], [360, 160], [400, 130], [440, 175], [480, 150]] as $b => [$x, $h])
            <rect x="{{ $x }}" y="{{ 235 - $h }}" width="24" height="{{ $h }}" rx="5" fill="{{ $b % 2 ? '#E8A955' : '#3a3e48' }}"/>
        @endforeach
        <rect x="200" y="60" width="130" height="10" rx="5" fill="#F2C27D"/>
    </svg>
@else
    {{-- Generic cover for projects without a screenshot yet --}}
    <svg viewBox="0 0 600 300" class="size-full" role="img" aria-label="{{ $case['name'] }}: {{ $case['type'] }}">
        <rect width="600" height="300" fill="#15171C"/>
        <g stroke="#F2C27D" stroke-opacity=".07">@for ($x = 0; $x <= 600; $x += 30)<path d="M{{ $x }} 0V300"/>@endfor @for ($y = 0; $y <= 300; $y += 30)<path d="M0 {{ $y }}H600"/>@endfor</g>
        <circle cx="520" cy="40" r="120" fill="#E8A955" fill-opacity=".08"/>
        <text x="48" y="150" fill="#ffffff" font-family="Poppins, sans-serif" font-size="40" font-weight="700">{{ \Illuminate\Support\Str::before($case['name'], ' (') }}</text>
        <text x="48" y="190" fill="#F2C27D" font-family="Lora, serif" font-style="italic" font-size="20">{{ \Illuminate\Support\Str::limit($case['type'], 52) }}</text>
    </svg>
@endif
