<script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
<script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>

<script>
    document.getElementById('show-password')?.addEventListener('change', function() {
        document.querySelectorAll('#password, #password_confirmation').forEach((input) => {
            input.type = this.checked ? 'text' : 'password';
        });
    });
</script>
{{-- Plugin khusus halaman (chart, datatables, dll) dipasang lewat @push('scripts') di halaman masing-masing --}}

@livewireScripts
