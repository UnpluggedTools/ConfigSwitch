(function () {
    function mount() {
        const tab = document.getElementById('tab_new_modules');
        const controls = document.getElementById('cs-controls');
        if (!tab || !controls) return;
        const list = tab.querySelector('ul.Inputfields');
        if (list) {
            const row = document.createElement('li');
            row.className = 'Inputfield InputfieldMarkup cs-row';
            row.append(controls);
            list.prepend(row);
        } else {
            tab.prepend(controls);
        }
        controls.hidden = false;
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', mount);
    else mount();
})();
