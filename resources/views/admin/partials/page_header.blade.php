{{-- Shared admin page chrome: title + optional lead + primary actions. --}}
@php
    $title = $title ?? '';
    $lead = $lead ?? null;
@endphp
<div class="hms-page-head">
    <div class="hms-page-head__text">
        <h1>{{ $title }}</h1>
        @if (! empty($lead))
            <p class="hms-page-head__lead">{{ $lead }}</p>
        @endif
    </div>
    @if (! empty($actions) || ! empty($slot ?? null))
        <div class="hms-page-head__actions">
            @if (! empty($actions))
                {!! $actions !!}
            @endif
            {{ $slot ?? '' }}
        </div>
    @endif
</div>
