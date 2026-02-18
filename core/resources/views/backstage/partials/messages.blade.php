<script>
    setTimeout(() => {
        @if(session()->has('success'))
        Swal.fire({
            title: 'Success!',
            text: '{!!  str(session()->get('success'))->replace('\'', '\\\'') !!}',
            icon: 'success',
            confirmButtonText: 'Yay!'
        })
        @elseif(session()->has('error'))
        Swal.fire({
            title: 'Error!',
            text: '{!!  str(session()->get('error'))->replace('\'', '\\\'') !!}',
            icon: 'error',
            confirmButtonText: 'Aah!'
        })
        @endif
    }, 500);
</script>
