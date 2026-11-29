function normalize(text) {
    return (text || '')
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .trim();
}

function initScheduleFilter() {
    const root = document.querySelector('[data-schedule-root]');
    if (!root) {
        return;
    }

    const storageKey = 'rota_ifto_schedule_favs_' + (root.dataset.eventId || 'default');
    let favorites = new Set();
    try {
        const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
        if (Array.isArray(saved)) {
            favorites = new Set(saved.map(String));
        }
    } catch {
        favorites = new Set();
    }

    const saveFavorites = () => {
        try {
            localStorage.setItem(storageKey, JSON.stringify([...favorites]));
        } catch {
            // ignore storage quota errors
        }
    };

    const dayButtons = [...root.querySelectorAll('[data-schedule-day]')];
    const sportButtons = [...root.querySelectorAll('[data-schedule-sport]')];
    const searchInput = root.querySelector('[data-schedule-search]');
    const venueSelect = root.querySelector('[data-schedule-venue]');
    const favToggle = root.querySelector('[data-schedule-fav-only]');
    const countEl = root.querySelector('[data-schedule-count]');
    const emptyEl = root.querySelector('[data-schedule-empty]');
    const items = [...root.querySelectorAll('[data-schedule-item]')];

    let activeDay = dayButtons[0]?.dataset.scheduleDay || 'all';
    let activeSport = 'all';
    let favOnly = false;

    const syncFavoriteStars = () => {
        items.forEach((item) => {
            const btn = item.querySelector('[data-schedule-fav-btn]');
            if (!btn) {
                return;
            }
            const isFav = favorites.has(item.dataset.scheduleId);
            btn.setAttribute('aria-pressed', isFav ? 'true' : 'false');
            btn.textContent = isFav ? '★' : '☆';
        });
    };

    const applyFilters = () => {
        const query = normalize(searchInput?.value || '');
        const venue = venueSelect?.value || 'all';
        let visible = 0;

        items.forEach((item) => {
            const matchDay = activeDay === 'all' || item.dataset.day === activeDay;
            const matchSport = activeSport === 'all' || item.dataset.sport === activeSport;
            const matchVenue = venue === 'all' || item.dataset.venue === venue;
            const matchFav = !favOnly || favorites.has(item.dataset.scheduleId);
            const matchQuery = query === '' || (item.dataset.search || '').includes(query);

            const show = matchDay && matchSport && matchVenue && matchFav && matchQuery;
            item.hidden = !show;
            if (show) {
                visible += 1;
            }
        });

        dayButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', btn.dataset.scheduleDay === activeDay ? 'true' : 'false');
        });

        sportButtons.forEach((btn) => {
            btn.setAttribute('aria-pressed', btn.dataset.scheduleSport === activeSport ? 'true' : 'false');
        });

        if (favToggle) {
            favToggle.setAttribute('aria-pressed', favOnly ? 'true' : 'false');
        }

        if (countEl) {
            const activeDayBtn = dayButtons.find((btn) => btn.dataset.scheduleDay === activeDay);
            const dayText = activeDay === 'all'
                ? 'Todos os dias'
                : (activeDayBtn?.dataset.dayTitle || activeDay);
            const label = visible === 1 ? '1 atividade' : `${visible} atividades`;
            countEl.textContent = `${label} · ${dayText}`;
        }

        if (emptyEl) {
            emptyEl.hidden = visible > 0;
        }
    };

    dayButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeDay = btn.dataset.scheduleDay || 'all';
            applyFilters();
        });
    });

    sportButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeSport = btn.dataset.scheduleSport || 'all';
            applyFilters();
        });
    });

    if (favToggle) {
        favToggle.addEventListener('click', () => {
            favOnly = !favOnly;
            applyFilters();
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (venueSelect) {
        venueSelect.addEventListener('change', applyFilters);
    }

    items.forEach((item) => {
        const btn = item.querySelector('[data-schedule-fav-btn]');
        if (!btn) {
            return;
        }
        btn.addEventListener('click', () => {
            const id = item.dataset.scheduleId;
            if (favorites.has(id)) {
                favorites.delete(id);
            } else {
                favorites.add(id);
            }
            saveFavorites();
            syncFavoriteStars();
            if (favOnly) {
                applyFilters();
            }
        });
    });

    syncFavoriteStars();
    applyFilters();
}

document.addEventListener('DOMContentLoaded', initScheduleFilter);
