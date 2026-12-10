@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-red text-sm text-red-600 dark:text-red-400 space-y-1', 'style' => 'font-size: 0.82rem; margin-top: 0.4rem;']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
