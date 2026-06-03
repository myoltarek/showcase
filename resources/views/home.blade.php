@extends('layouts.app')
@push('styles')
    <style>
        .module-card img {
            width: 120px;
            object-fit: cover;
        }
        iframe {
            width: 100%;
            height: calc(100vh - 150px);
            border: none;
        }
    </style>
@endpush
@section('content')
<div class="iframe-container" style="width: 100%; height: 80vh; overflow: hidden;">
    <iframe
        src="{{ $finalUrl ?? '' }}"
        frameborder="0"
        style="width: 100%; height: 100%; border: none;"
        allowfullscreen>
    </iframe>
</div>
@endsection

@push('scripts')

@endpush
