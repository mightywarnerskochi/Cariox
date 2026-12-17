@extends('website.layouts.app')

@section('title', 'Page Not Found | ' . ($siteSetting->company_name ?? 'Cariox'))

@push('head')
    <meta name="robots" content="noindex, follow">
@endpush

@section('content')

    <div class="inner-vector">
        <picture><img src="{{ asset('assets/images/inner/inner-vector.png') }}" alt=""></picture>
    </div>
<section class="inner-banner contact-banner">
    <div class="container-ctn w-100">
        <div class="content">
         
        </div>
    </div>
</section>
<section class="not-found-page">
    <div class="bg-vector">
        <picture>
            <img src="{{ asset('assets/images/inner/inner-vector.png') }}" alt="vector">
        </picture>
    </div>
    <div class="container-ctn">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-5 col-md-6 text-center text-md-end pe-md-5 mb-5 mb-md-0">
                <div class="graphic-404">
                    <img loading="lazy" src="{{ asset('assets/images/404.png') }}" alt="404" class="img-fluid" style="max-width: 320px;">
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="content-404">
                    <h1 class="h2">Sorry, we couldn't find that page</h1>
                    <p>The page you are looking for doesn't exist or may have moved. If you followed a link on our site, please let us know so we can fix it.</p>
                    <div class="action-buttons d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ url('/') }}" class="btn btn-gradient">Back to Home</a>
                        <a href="{{ url('contact') }}" class="btn btn-outline-custom">Contact Support</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection