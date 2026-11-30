const TOURISM_CATEGORY = 'turismo';

function syncTourismFields(select) {
    const form = select.closest('form');
    if (!form) {
        return;
    }

    const panel = form.querySelector('[data-tourism-fields]');
    if (!panel) {
        return;
    }

    const isTourism = select.value === TOURISM_CATEGORY;
    panel.hidden = !isTourism;

    panel.querySelectorAll('input, textarea, select').forEach((field) => {
        field.disabled = !isTourism;
    });
}

document.querySelectorAll('[data-category-select]').forEach((select) => {
    syncTourismFields(select);
    select.addEventListener('change', () => syncTourismFields(select));
});
