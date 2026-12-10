@foreach ($inventory['sections'] as $section)
<section class="shell section technical-section" id="{{ $section['id'] }}" aria-labelledby="{{ $section['id'] }}-title">
    <div class="section-heading"><div><p class="eyebrow">{{ __('TECHNISCHE AUSSTATTUNG') }}</p><h2 id="{{ $section['id'] }}-title">{{ __($section['title']) }}</h2></div><p>{{ __($section['description']) }}</p></div>
    <ul class="technical-list">
        @foreach ($section['items'] as $item)
        <li class="technical-item">
            <span class="technical-quantity" aria-label="{{ __(':count Stück', ['count' => $item['quantity']]) }}">{{ $item['quantity'] }} ×</span>
            <div><h3>{{ $item['manufacturer'] }} {{ $item['model'] }}</h3><p>{{ __($item['type']) }}</p>@if($item['note'])<p class="technical-note">{{ __($item['note']) }}</p>@endif</div>
        </li>
        @endforeach
    </ul>
    @if($section['id'] === 'netzwerk')
    <p class="source-note">{{ __('Die Liste beschreibt den erfassten Gerätebestand. Verkabelung, Port-Zuordnung und nutzbare Verbindungen werden für die jeweilige Produktion abgestimmt.') }}</p>
    @endif
</section>
@endforeach
