function initGuideTabs() {
    const tabBar = document.querySelector('[data-guide-tabs]');
    if (!tabBar) {
        return;
    }

    const buttons = [...tabBar.querySelectorAll('[data-guide-tab]')];
    const panels = [...document.querySelectorAll('[data-guide-panel]')];
    if (buttons.length === 0 || panels.length === 0) {
        return;
    }

    const activate = (tabName, updateHash = false) => {
        const exists = panels.some((p) => p.dataset.guidePanel === tabName);
        const target = exists ? tabName : buttons[0].dataset.guideTab;

        buttons.forEach((btn) => {
            const active = btn.dataset.guideTab === target;
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        panels.forEach((panel) => {
            panel.hidden = panel.dataset.guidePanel !== target;
        });

        if (updateHash && window.history?.replaceState) {
            window.history.replaceState(null, '', '#' + target);
        }
    };

    const params = new URLSearchParams(window.location.search);
    const hash = window.location.hash.replace('#', '');
    let initial = tabBar.dataset.defaultTab || buttons[0].dataset.guideTab;

    if (params.has('category') || params.has('subcategory')) {
        initial = 'locais';
    } else if (hash && panels.some((p) => p.dataset.guidePanel === hash)) {
        initial = hash;
    }

    buttons.forEach((btn) => {
        btn.addEventListener('click', () => activate(btn.dataset.guideTab, true));
    });

    activate(initial, false);
}

document.addEventListener('DOMContentLoaded', initGuideTabs);
