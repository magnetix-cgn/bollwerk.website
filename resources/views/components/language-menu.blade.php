<details class="language-menu">
    <summary>@include('components.language-symbol', ['code' => app()->getLocale()])<span>{{ __('Sprache') }}</span><span class="language-chevron" aria-hidden="true">⌄</span></summary>
    <form class="language-options" method="get" action="{{ request()->url() }}" aria-label="{{ __('Sprache wählen') }}">
        @foreach(request()->only(['suche', 'ansicht']) as $key => $value)
        @if(is_string($value))<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endif
        @endforeach
        @foreach(\App\Support\Language::OPTIONS as $code => $name)
        <button type="submit" name="lang" value="{{ $code }}" lang="{{ $code }}" @if(app()->getLocale() === $code) aria-current="true" @endif>@include('components.language-symbol', ['code' => $code])<span>{{ $name }}</span></button>
        @endforeach
    </form>
</details>
