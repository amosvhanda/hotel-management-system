@extends('frontend.main_master')
@section('title', 'Gallery')
@section('main')

@php($site = App\Models\SiteSetting::current())
@include('frontend.body.page_head', [
    'kicker' => $site->home('gallery_kicker'),
    'title' => $site->home('gallery_title'),
])

<section class="hms-band hms-band--paper">
    <div class="container">
        @if ($gallery->isEmpty())
            <div class="hms-empty hms-empty--brand">
                <img src="{{ $site->logo_url }}" alt="{{ $site->name }}" class="hms-empty__logo">
                <h3>No photos yet</h3>
                <p>Photographs of the hotel will appear here once they are added.</p>
                <a href="{{ route('froom.all') }}" class="hms-btn mt-2">Browse rooms</a>
            </div>
        @else
            <div class="hms-gallery gallery-view">
                @foreach ($gallery as $item)
                    <figure class="hms-gallery__item">
                        <a href="{{ asset($item->photo_name) }}?v=3" class="gallery-icon">
                            <img src="{{ asset($item->photo_name) }}?v=3" alt="{{ $item->caption ?: $site->name }}" loading="lazy">
                        </a>
                        @if ($item->caption)
                            <figcaption>{{ $item->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
