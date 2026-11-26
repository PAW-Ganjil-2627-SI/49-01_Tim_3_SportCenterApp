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
const dropdownTriggerClasses = [
	'flex', 'w-full', 'items-center', 'justify-between', 'gap-3', 'rounded-xl',
	'border', 'border-gray-300', 'bg-gray-50', 'px-4', 'py-2.5', 'text-left',
	'text-sm', 'text-gray-900', 'shadow-sm', 'outline-none', 'transition',
	'hover:bg-gray-100', 'focus:border-indigo-500', 'focus:ring-2',
	'focus:ring-indigo-500/20', 'dark:border-gray-800', 'dark:bg-gray-950',
	'dark:text-white', 'dark:hover:bg-gray-800',
];

const dropdownMenuClasses = [
	'absolute', 'left-0', 'top-full', 'z-40', 'mt-2', 'max-h-60', 'w-full',
	'min-w-48', 'overflow-y-auto', 'overflow-x-hidden', 'rounded-xl', 'border',
	'border-gray-200', 'bg-white', 'py-1', 'shadow-xl', 'dark:border-gray-700',
	'dark:bg-gray-900',
];

const dropdownOptionClasses = [
	'block', 'w-full', 'px-4', 'py-2.5', 'text-left', 'text-sm', 'transition',
	'hover:bg-gray-100', 'focus:bg-gray-100', 'focus:outline-none',
	'dark:hover:bg-gray-800', 'dark:focus:bg-gray-800',
];

const dropdownSelectedClasses = [
	'bg-indigo-50', 'font-semibold', 'text-indigo-700',
	'dark:bg-indigo-500/10', 'dark:text-indigo-300',
];

function enhanceSelect(select) {
	const isCustomerPicker = select.id === 'pilihPelanggan';
	const wrapper = document.createElement('div');
	wrapper.className = isCustomerPicker
		? 'relative w-full sm:w-auto sm:min-w-48'
		: 'relative mt-1.5 w-full';

	const trigger = document.createElement('button');
	trigger.type = 'button';
	trigger.classList.add(...dropdownTriggerClasses);
	if (isCustomerPicker) trigger.classList.add('sm:min-w-48');
	trigger.setAttribute('aria-haspopup', 'listbox');
	trigger.setAttribute('aria-expanded', 'false');

	const label = document.createElement('span');
	label.className = 'min-w-0 flex-1 truncate';
	label.textContent = select.selectedOptions[0]?.textContent.trim() ?? '';

	const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
	chevron.setAttribute('viewBox', '0 0 20 20');
	chevron.setAttribute('fill', 'currentColor');
	chevron.setAttribute('aria-hidden', 'true');
	chevron.classList.add('h-4', 'w-4', 'shrink-0', 'text-gray-500', 'transition-transform');
	chevron.innerHTML = '<path fill-rule="evenodd" d="M5.22 7.22a.75.75 0 011.06 0L10 10.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 8.28a.75.75 0 010-1.06z" clip-rule="evenodd" />';
	trigger.append(label, chevron);

	const menu = document.createElement('div');
	menu.classList.add(...dropdownMenuClasses, 'hidden');
	menu.setAttribute('role', 'listbox');

	const options = Array.from(select.options).map((selectOption) => {
		const option = document.createElement('button');
		option.type = 'button';
		option.setAttribute('role', 'option');
		option.setAttribute('aria-selected', String(selectOption.selected));
		option.classList.add(...dropdownOptionClasses);
		option.dataset.value = selectOption.value;
		option.textContent = selectOption.textContent.trim();
		if (selectOption.selected) {
			option.classList.add(...dropdownSelectedClasses);
		} else {
			option.classList.add('text-gray-700', 'dark:text-gray-200');
		}

		option.addEventListener('click', () => {
			select.value = selectOption.value;
			label.textContent = selectOption.textContent.trim();
			select.dispatchEvent(new Event('change', { bubbles: true }));

			options.forEach((item) => {
				const isSelected = item === option;
				item.setAttribute('aria-selected', String(isSelected));
				item.classList.remove(...dropdownSelectedClasses, 'text-gray-700', 'dark:text-gray-200');
				item.classList.add(...(isSelected ? dropdownSelectedClasses : ['text-gray-700', 'dark:text-gray-200']));
			});

			setOpen(false);
			trigger.focus();
		});

		return option;
	});

	menu.append(...options);
	wrapper.append(trigger, menu);
	select.classList.add('hidden');
	select.insertAdjacentElement('afterend', wrapper);

	function setOpen(isOpen) {
		menu.classList.toggle('hidden', !isOpen);
		trigger.setAttribute('aria-expanded', String(isOpen));
		chevron.classList.toggle('rotate-180', isOpen);
	}

	trigger.addEventListener('click', () => setOpen(menu.classList.contains('hidden')));
	document.addEventListener('click', (event) => {
		if (!wrapper.contains(event.target)) setOpen(false);
	});
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape') setOpen(false);
	});
}

document.querySelectorAll('select').forEach(enhanceSelect);
import './bootstrap';
