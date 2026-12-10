@if($code === 'ksh')
<svg class="language-symbol language-symbol-cologne" viewBox="0 0 32 36" aria-hidden="true" focusable="false">
    <path d="M1 1h30v18c0 8-7 13-15 16C8 32 1 27 1 19Z" fill="#fff" stroke="#b8b8b8"/>
    <path d="M1.5 1.5h29V13h-29Z" fill="#d71920"/>
    @foreach([3,12,21] as $x)
    <path d="M0 0 2 2 4-1 6 2 8 0 7 6H1Z" transform="translate({{ $x }} 5)" fill="#ffcf35"/>
    @endforeach
    @foreach([[4,16],[10,16],[16,16],[22,16],[28,16],[7,22],[13,22],[19,22],[25,22],[12,28],[20,28]] as [$x,$y])
    <path d="M0-2C-1 0-2 1-2 2a2 2 0 0 0 4 0C2 1 1 0 0-2Z" transform="translate({{ $x }} {{ $y }})" fill="#111"/>
    @endforeach
</svg>
@else
<svg class="language-symbol" viewBox="0 0 32 24" aria-hidden="true" focusable="false">
    @switch($code)
        @case('de')
        <path fill="#151515" d="M0 0h32v8H0Z"/><path fill="#d71920" d="M0 8h32v8H0Z"/><path fill="#ffce00" d="M0 16h32v8H0Z"/>
        @break
        @case('en')
        <path fill="#012169" d="M0 0h32v24H0Z"/><path stroke="#fff" stroke-width="6" d="m0 0 32 24M32 0 0 24"/><path stroke="#c8102e" stroke-width="2" d="m0 0 32 24M32 0 0 24"/><path stroke="#fff" stroke-width="8" d="M16 0v24M0 12h32"/><path stroke="#c8102e" stroke-width="4" d="M16 0v24M0 12h32"/>
        @break
        @case('ru')
        <path fill="#fff" d="M0 0h32v8H0Z"/><path fill="#0039a6" d="M0 8h32v8H0Z"/><path fill="#d52b1e" d="M0 16h32v8H0Z"/>
        @break
        @case('es')
        <path fill="#aa151b" d="M0 0h32v24H0Z"/><path fill="#f1bf00" d="M0 6h32v12H0Z"/>
        @break
        @case('nl')
        <path fill="#ae1c28" d="M0 0h32v8H0Z"/><path fill="#fff" d="M0 8h32v8H0Z"/><path fill="#21468b" d="M0 16h32v8H0Z"/>
        @break
        @case('pl')
        <path fill="#fff" d="M0 0h32v12H0Z"/><path fill="#dc143c" d="M0 12h32v12H0Z"/>
        @break
    @endswitch
</svg>
@endif
