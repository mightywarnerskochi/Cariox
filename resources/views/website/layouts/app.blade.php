<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    
    <title>@hasSection('title')@yield('title')@else{{ $pageMeta->meta_title ?? ($siteSetting->company_name ?? 'Cariox - Industrial Automation Solutions') }}@endif</title>
    <meta name="description" content="{{ $pageMeta->meta_description ?? 'Cariox provides cutting-edge industrial automation, marking, coding, and inspection systems for modern manufacturing.' }}">
    <meta name="keywords" content="{{ $pageMeta->meta_keywords ?? $pageMeta->meta_keyword ?? '' }}">
    
    <link rel="canonical" href="{{ $pageMeta->canonical_url ?? url()->current() }}">
    @stack('head')
    @include('website.partials.structured-data')

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageMeta->og_title ?? $pageMeta->meta_title ?? $siteSetting->company_name }}">
    <meta property="og:description" content="{{ $pageMeta->og_description ?? $pageMeta->meta_description ?? '' }}">
    <meta property="og:image" content="{{ $pageMeta->og_image_url ?? $siteSetting->logo_url }}">

    <!-- Other Meta -->
    {!! $pageMeta->other_meta ?? $pageMeta->other_meta_tags ?? '' !!}

    <!-- Performance Optimizations -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://code.jquery.com">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Favicons -->
    <link rel="shortcut icon" href="{{ $siteSetting->favicon_url ?? asset('assets/images/fav.png') }}" type="image/png" />
    <link rel="apple-touch-icon" sizes="128x128" href="{{ $siteSetting->favicon_url ?? asset('assets/images/fav.png') }}" />

    <!-- Libraries -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.css" />
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css" /> -->
    <link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/lib/jquery.fancybox.min.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css">

    <!-- Main Style -->
    <link rel="stylesheet" href="{{ asset('assets/scss/style.css') }}?v={{ @filemtime(public_path('assets/scss/style.css')) }}" />

    @if($siteSetting->gtm_ids)
        @foreach(explode("\n", str_replace("\r", "", $siteSetting->gtm_ids)) as $gtmId)
            @php $gtmId = trim($gtmId); @endphp
            @if($gtmId)
                <!-- Google Tag Manager -->
                <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
                j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
                'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
                })(window,document,'script','dataLayer','{{ $gtmId }}');</script>
                <!-- End Google Tag Manager -->
            @endif
        @endforeach
    @endif

    {!! $siteSetting->custom_head_scripts !!}
</head>

<body>
    @if($siteSetting->gtm_ids)
        @foreach(explode("\n", str_replace("\r", "", $siteSetting->gtm_ids)) as $gtmId)
            @php $gtmId = trim($gtmId); @endphp
            @if($gtmId)
                <!-- Google Tag Manager (noscript) -->
                <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}"
                height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
                <!-- End Google Tag Manager (noscript) -->
            @endif
        @endforeach
    @endif

    {!! $siteSetting->custom_body_scripts !!}
    
    @include('website.partials.header')

    @yield('content')

    @include('website.partials.footer')
    
    @include('website.partials.enquiry-popup')
    @include('website.partials.general-enquiry-popup')
    @include('website.partials.download-brochure-popup')

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" defer></script>
<script src="{{ asset('assets/js/lib/jquery.fancybox.min.js') }}" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
<script src="{{ asset('assets/js/lib/jquery.star-rating-svg.min.js') }}" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

<script src="{{ asset('assets/js/script.js') }}?v={{ @filemtime(public_path('assets/js/script.js')) }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    $(document).on('show.bs.modal', '#siteEnquiryForm', function (event) {
        var button = $(event.relatedTarget);
        var productName = button.data('product-name');
        var productId = button.data('product-id');
        var modal = $(this);
        modal.find('#product_enquiry').val(productName || '');
        modal.find('#product_id_enquiry').val(productId || '');
    });

    $(document).on('show.bs.modal', '#downloadBrochureForm', function (event) {
        var button = $(event.relatedTarget);
        var productName = button.data('product-name');
        var brochurePath = button.data('product-brochure');
        var modal = $(this);
        modal.find('#brochure_product_name').val(productName || '');
        modal.find('#product_enquiry_readonly').val(productName || '');
        modal.find('#brochure_file_path').val(brochurePath || '');
    });
});
</script>
@php
    // Field errors are shown inline on the contact page; elsewhere (popup forms) show the first one here.
    $formError = $errors->first('g-recaptcha-response') ?: $errors->first('form') ?: (request()->routeIs('contact') ? null : $errors->first());
@endphp
@if ($formError)
    <div id="recaptchaError" role="alert" style="position: fixed; left: 50%; bottom: 20px; transform: translateX(-50%); z-index: 99999; max-width: 90%; padding: 12px 40px 12px 16px; border-radius: 6px; background: #fee2e2; color: #991b1b; font-size: 0.9rem; box-shadow: 0 4px 12px rgba(0,0,0,.15);">
        {{ $formError }}
        <button type="button" aria-label="Close" onclick="this.parentElement.remove()" style="position: absolute; right: 10px; top: 8px; background: none; border: none; font-size: 1.1rem; color: inherit; cursor: pointer;">&times;</button>
    </div>
@endif

@if (\App\Rules\Recaptcha::enabled())
{{-- Badge hidden; the notice Google requires instead is in the footer --}}
<style>.grecaptcha-badge { visibility: hidden !important; }</style>
<script src="https://www.google.com/recaptcha/api.js?render={{ config('services.recaptcha.site_key') }}"></script>
@endif
<script>
    // Returns a promise with a fresh reCAPTCHA v3 token ('' when reCAPTCHA is not configured).
    window.getRecaptchaToken = function (action) {
        if (typeof grecaptcha === 'undefined') return Promise.resolve('');
        return new Promise(function (resolve, reject) {
            grecaptcha.ready(function () {
                grecaptcha.execute(@json(config('services.recaptcha.site_key')), { action: action }).then(resolve, reject);
            });
        });
    };

    // Client-side checks for the website forms (popups use novalidate, so the browser won't do it).
    // Shows the form's own "#<id>Error" span when there is one, otherwise adds one under the field.
    window.validateSiteForm = function (form) {
        var firstInvalid = null;
        form.querySelectorAll('input, textarea, select').forEach(function (el) {
            if (el.type === 'hidden' || el.disabled || el.readOnly || el.name === 'website_url' || !el.name) return;
            var value = (el.value || '').trim();
            var message = '';

            if (el.type === 'tel') {
                var digits = value.replace(/\D/g, '');
                var dial = (el._iti && el._iti.getSelectedCountryData().dialCode) || el.getAttribute('data-dial-code') || '';
                var national = dial && digits.indexOf(dial) === 0 ? digits.slice(dial.length) : digits;
                if ((el.required || national.length) && (national.length < 6 || digits.length > 15)) {
                    message = 'Please enter a valid phone number';
                }
            } else if (el.required && !value) {
                message = el.dataset.requiredMessage || ('Please enter your ' + (el.getAttribute('placeholder') || 'details').toLowerCase());
            } else if (value && el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value)) {
                message = 'Please enter a valid email';
            }

            window.setFieldError(el, message);
            if (message && !firstInvalid) firstInvalid = el;
        });
        if (firstInvalid) firstInvalid.focus();
        return !firstInvalid;
    };

    window.setFieldError = function (el, message) {
        var box = el.id ? document.getElementById(el.id + 'Error') : null;
        if (!box) {
            var group = el.closest('.formGroup') || el.parentElement;
            box = group.querySelector('.error-message[data-auto]');
            if (!box && message) {
                box = document.createElement('span');
                box.className = 'error-message';
                box.setAttribute('data-auto', '');
                group.appendChild(box);
            }
        }
        el.classList.toggle('is-invalid', !!message);
        el.setAttribute('aria-invalid', message ? 'true' : 'false');
        if (!box) return;
        if (message) box.textContent = message;
        box.classList.toggle('d-none', !message);
        box.style.display = message ? 'block' : 'none';
    };

    // Clear a field's error as soon as the visitor edits it.
    document.addEventListener('input', function (e) {
        if (e.target.matches && e.target.matches('form[data-recaptcha] *, form[data-validate] *') && e.target.classList.contains('is-invalid')) {
            window.setFieldError(e.target, '');
        }
    });

    // Website forms: validate first, then (data-recaptcha forms) add a reCAPTCHA token and submit.
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.matches || !form.matches('form[data-recaptcha], form[data-validate]') || form.dataset.recaptchaReady === '1') return;

        if (!window.validateSiteForm(form)) {
            e.preventDefault();
            e.stopImmediatePropagation();
            return;
        }
        if (!form.matches('form[data-recaptcha]')) return; // e.g. the AJAX brochure form handles its own submit
        e.preventDefault();

        var buttons = form.querySelectorAll('[type="submit"]');
        buttons.forEach(function (b) { b.disabled = true; });

        window.getRecaptchaToken(form.dataset.recaptcha).then(function (token) {
            var input = form.querySelector('input[name="g-recaptcha-response"]');
            if (!input) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'g-recaptcha-response';
                form.appendChild(input);
            }
            input.value = token;
            form.dataset.recaptchaReady = '1';
            form.submit();
        }).catch(function () {
            buttons.forEach(function (b) { b.disabled = false; });
            alert('Could not verify reCAPTCHA. Please try again.');
        });
    }, true);
</script>
@stack('scripts')
</body>
</html>