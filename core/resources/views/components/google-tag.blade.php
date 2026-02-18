@env(['staging', 'production'])
    @if(config('sai.google_tag'))
        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('sai.google_tag') }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }

            gtag('js', new Date());

            gtag('config', '{{ config('core.google_tag') }}');
        </script>
    @endif
@endenv
