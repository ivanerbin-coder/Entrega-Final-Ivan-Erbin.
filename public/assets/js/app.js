document.addEventListener('DOMContentLoaded', () => {
    const filterForm = document.getElementById('filterForm');
    if (filterForm) {
        const brandSelect = filterForm.querySelector('select[name="brand"]');
        if (brandSelect) {
            brandSelect.addEventListener('change', () => filterForm.submit());
        }
    }

    document.querySelectorAll('[data-confirm-delete]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            if (!confirm('¿Seguro que deseas eliminar esta publicación? Esta acción no se puede deshacer.')) {
                e.preventDefault();
            }
        });
    });

    const chatBox = document.getElementById('chatBox');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
});
