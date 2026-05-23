<script>
    document.querySelectorAll('.category-delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            const name = this.dataset.categoryName || 'Bu kategori';

            Swal.fire({
                title: 'Kategoriyi silmek istiyor musunuz?',
                text: `"${name}" kalıcı olarak silinecek. İçinde kitap varsa silinemez.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#71717a',
                confirmButtonText: 'Evet, sil',
                cancelButtonText: 'İptal',
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });
    });
</script>
