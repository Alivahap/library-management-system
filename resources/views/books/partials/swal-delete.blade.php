@can('manage-library')
<script>
    document.querySelectorAll('.book-delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const title = this.dataset.bookTitle || 'Bu kitap';

            Swal.fire({
                title: 'Çöp kutusuna taşınsın mı?',
                text: `"${title}" çöp kutusuna alınacak. Daha sonra geri yükleyebilir veya kalıcı silebilirsiniz.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#71717a',
                confirmButtonText: 'Evet, çöp kutusuna at',
                cancelButtonText: 'İptal',
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
@endcan
