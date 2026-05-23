<script>
    document.querySelectorAll('.book-force-delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const title = this.dataset.bookTitle || 'Bu kitap';

            Swal.fire({
                title: 'Kalıcı olarak silinsin mi?',
                text: `"${title}" ve kapak görseli geri getirilemez şekilde silinecek.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#71717a',
                confirmButtonText: 'Evet, kalıcı sil',
                cancelButtonText: 'İptal',
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
