@env(['staging', 'production'])
    @if(config('core.fathom_code'))
    <!-- Fathom - beautiful, simple website analytics -->
    <script src="https://cdn.usefathom.com/script.js" data-site="{{ config('core.fathom_code') }}" defer></script>
    <!-- / Fathom -->
    @endif
@endenv
