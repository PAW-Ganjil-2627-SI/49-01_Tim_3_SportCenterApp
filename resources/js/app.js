const themeStorageKey = 'venue-theme';
const themeToggle = document.querySelector('[data-theme-toggle]');

function setTheme(theme) {
    const isNight = theme === 'night';

    document.documentElement.classList.toggle('dark', isNight);
    document.documentElement.style.colorScheme = isNight ? 'dark' : 'light';
    localStorage.setItem(themeStorageKey, isNight ? 'night' : 'light');

    if (themeToggle) {
        themeToggle.setAttribute('aria-label', isNight ? 'Aktifkan mode terang' : 'Aktifkan mode malam');
        themeToggle.setAttribute('title', isNight ? 'Aktifkan mode terang' : 'Aktifkan mode malam');
        themeToggle.setAttribute('aria-pressed', String(isNight));
        themeToggle.querySelector('[data-theme-label]').textContent = isNight ? 'Mode terang' : 'Mode malam';
    }
}

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        setTheme(document.documentElement.classList.contains('dark') ? 'light' : 'night');
    });

    setTheme(document.documentElement.classList.contains('dark') ? 'night' : 'light');
}
