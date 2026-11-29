function normalize(text) {
    return (text || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
}

function initEstablishmentsSearch() {
    const input = document.getElementById('busca-estabelecimentos');
    const accordions = [...document.querySelectorAll('[data-est-group]')];
    const emptyEl = document.getElementById('estabelecimentos-busca-vazia');

    if (!input || accordions.length === 0) {
        return;
    }

    const filter = () => {
        const query = normalize(input.value);
        let totalVisible = 0;

        accordions.forEach((accordion) => {
            const items = [...accordion.querySelectorAll('[data-est-item]')];
            const countEl = accordion.querySelector('[data-est-count]');
            let groupVisible = 0;

            items.forEach((item) => {
                const match = query === '' || (item.dataset.search || '').includes(query);
                item.hidden = !match;
                if (match) {
                    groupVisible += 1;
                    totalVisible += 1;
                }
            });

            accordion.hidden = groupVisible === 0;
            if (query !== '' && groupVisible > 0) {
                accordion.open = true;
            }
            if (countEl) {
                countEl.textContent = `(${groupVisible})`;
            }
        });

        if (emptyEl) {
            emptyEl.hidden = totalVisible > 0;
        }
    };

    input.addEventListener('input', filter);
}

document.addEventListener('DOMContentLoaded', initEstablishmentsSearch);
