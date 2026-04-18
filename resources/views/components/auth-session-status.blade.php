@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'auth-session-alert', 'role' => 'alert']) }}>
        {{ $status }}
    </div>
@endif
