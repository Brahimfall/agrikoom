@php
    $gaMeasurementId = trim((string) config('services.google_analytics.measurement_id'));
    $gtmId = trim((string) config('services.google_analytics.gtm_id'));
@endphp

@if ($gtmId !== '')
    <!-- Google Tag Manager / Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtm.js?id={{ $gtmId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        @if ($gaMeasurementId !== '')
            gtag('config', @json($gaMeasurementId));
        @endif
    </script>
@elseif ($gaMeasurementId !== '')
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaMeasurementId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($gaMeasurementId));
    </script>
@endif
