<script>
    @if(session('success'))
        showToast("{{ session('success') }}", 'success');
    @endif

    @if(session('error'))
        showToast("{{ session('error') }}", 'error');
    @endif

    @if($errors -> any())
        showToast("Validasi Gagal! Periksa kembali inputan Anda.", 'error');
    @endif
</script>