(() => {
    if (window.GlobalDropdown) return;

    let uid = 0;
    let openInstance = null;
    const instances = new Map();

    const escapeText = (value) => String(value ?? '');

    const closeInstance = (instance, focusTrigger = false) => {
        if (!instance) return;
        instance.wrap.classList.remove('is-open', 'is-up');
        instance.trigger.setAttribute('aria-expanded', 'false');
        instance.trigger.removeAttribute('aria-activedescendant');
        instance.menu.hidden = true;
        instance.activeIndex = -1;
        if (openInstance === instance) openInstance = null;
        if (focusTrigger) instance.trigger.focus();
    };

    const closeAll = (except = null) => {
        for (const instance of instances.values()) {
            if (instance !== except) closeInstance(instance);
        }
    };

    const enhance = (select) => {
        if (!select || select.dataset.gddEnhanced === 'true' || select.multiple) return null;
        if (select.closest('.gdd')) return null;

        const id = ++uid;
        select.dataset.gddEnhanced = 'true';
        select.classList.add('gdd-native');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');

        const wrap = document.createElement('div');
        wrap.className = 'gdd';

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'gdd-trigger';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.setAttribute('aria-controls', `gdd-menu-${id}`);
        const labelText = select.getAttribute('aria-label')
            || select.closest('label')?.querySelector('.sr-only')?.textContent.trim()
            || select.getAttribute('name')
            || 'Pilih opsi';
        trigger.setAttribute('aria-label', labelText);

        const valueEl = document.createElement('span');
        valueEl.className = 'gdd-value';
        trigger.appendChild(valueEl);
        trigger.insertAdjacentHTML('beforeend', '<svg class="gdd-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>');

        const menu = document.createElement('ul');
        menu.className = 'gdd-menu';
        menu.id = `gdd-menu-${id}`;
        menu.setAttribute('role', 'listbox');
        menu.hidden = true;

        select.parentNode.insertBefore(wrap, select);
        wrap.appendChild(select);
        wrap.appendChild(trigger);
        wrap.appendChild(menu);

        const instance = {
            id,
            select,
            wrap,
            trigger,
            menu,
            valueEl,
            options: [],
            activeIndex: -1,
        };
        instances.set(select, instance);

        const sync = () => {
            const option = select.selectedIndex >= 0 ? select.options[select.selectedIndex] : null;
            const text = option ? option.textContent.trim() : '';
            const isPlaceholder = !select.value;
            valueEl.textContent = text || 'Pilih opsi';
            trigger.classList.toggle('is-placeholder', isPlaceholder);
            const disabled = Boolean(select.disabled);
            trigger.disabled = disabled;
            wrap.classList.toggle('is-disabled', disabled);
            menu.querySelectorAll('.gdd-option').forEach((li) => {
                const selected = li.dataset.value === select.value;
                li.classList.toggle('is-selected', selected);
                li.setAttribute('aria-selected', selected ? 'true' : 'false');
            });
        };

        const buildMenu = () => {
            menu.innerHTML = '';
            instance.options = [];
            let hasMedia = false;
            const checkSvg = '<svg class="gdd-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.3 4.3L19 7"/></svg>';
            [...select.options].forEach((option, index) => {
                if (option.disabled && option.value === '') return;
                if (option.disabled) return;
                const li = document.createElement('li');
                li.className = 'gdd-option';
                li.setAttribute('role', 'option');
                li.id = `gdd-opt-${id}-${index}`;
                li.dataset.value = option.value;
                const text = document.createElement('span');
                text.className = 'gdd-option-text';
                text.textContent = escapeText(option.textContent.trim());
                const image = option.dataset.image || '';
                if (image) {
                    hasMedia = true;
                    li.classList.add('gdd-option-has-media');
                    const head = document.createElement('span');
                    head.className = 'gdd-option-head';
                    head.appendChild(text);
                    head.insertAdjacentHTML('beforeend', checkSvg);
                    li.appendChild(head);
                    const media = document.createElement('span');
                    media.className = 'gdd-option-media';
                    const img = document.createElement('img');
                    img.src = image;
                    img.alt = '';
                    img.loading = 'lazy';
                    media.appendChild(img);
                    const meta = option.dataset.meta || '';
                    if (meta) {
                        const metaEl = document.createElement('span');
                        metaEl.className = 'gdd-option-meta';
                        metaEl.textContent = meta;
                        media.appendChild(metaEl);
                    }
                    li.appendChild(media);
                } else {
                    li.appendChild(text);
                    li.insertAdjacentHTML('beforeend', checkSvg);
                }
                const selected = option.value === select.value;
                li.classList.toggle('is-selected', selected);
                li.setAttribute('aria-selected', selected ? 'true' : 'false');
                menu.appendChild(li);
                instance.options.push(li);
            });
            menu.classList.toggle('gdd-menu-media', hasMedia);
        };

        const highlight = (index) => {
            if (!instance.options.length) {
                instance.activeIndex = -1;
                trigger.removeAttribute('aria-activedescendant');
                return;
            }
            const next = Math.max(0, Math.min(index, instance.options.length - 1));
            instance.activeIndex = next;
            instance.options.forEach((li, i) => li.classList.toggle('is-active', i === next));
            const active = instance.options[next];
            trigger.setAttribute('aria-activedescendant', active.id);
            if (typeof active.scrollIntoView === 'function') {
                active.scrollIntoView({ block: 'nearest' });
            }
        };

        const openMenu = () => {
            if (select.disabled) return;
            closeAll(instance);
            buildMenu();
            sync();
            wrap.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');
            menu.hidden = false;
            openInstance = instance;
            const selectedIndex = instance.options.findIndex((li) => li.dataset.value === select.value);
            highlight(selectedIndex >= 0 ? selectedIndex : 0);
            const rect = trigger.getBoundingClientRect();
            const menuHeight = menu.getBoundingClientRect().height;
            const spaceBelow = window.innerHeight - rect.bottom;
            wrap.classList.toggle('is-up', spaceBelow < menuHeight + 16 && rect.top > spaceBelow);
        };

        const choose = (li) => {
            if (!li) return;
            const nextValue = li.dataset.value ?? '';
            const changed = select.value !== nextValue;
            select.value = nextValue;
            sync();
            closeInstance(instance, true);
            if (changed) {
                select.dispatchEvent(new Event('input', { bubbles: true }));
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }
        };

        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            if (wrap.classList.contains('is-open')) closeInstance(instance);
            else openMenu();
        });

        trigger.addEventListener('keydown', (event) => {
            const key = event.key;
            if (!wrap.classList.contains('is-open')) {
                if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(key)) {
                    event.preventDefault();
                    openMenu();
                }
                return;
            }
            if (key === 'Escape') {
                event.preventDefault();
                closeInstance(instance, true);
            } else if (key === 'Tab') {
                closeInstance(instance);
            } else if (key === 'ArrowDown') {
                event.preventDefault();
                highlight(instance.activeIndex + 1);
            } else if (key === 'ArrowUp') {
                event.preventDefault();
                highlight(instance.activeIndex - 1);
            } else if (key === 'Home') {
                event.preventDefault();
                highlight(0);
            } else if (key === 'End') {
                event.preventDefault();
                highlight(instance.options.length - 1);
            } else if (key === 'Enter' || key === ' ') {
                event.preventDefault();
                choose(instance.options[instance.activeIndex]);
            }
        });

        menu.addEventListener('mousedown', (event) => event.preventDefault());
        menu.addEventListener('click', (event) => {
            const li = event.target.closest('.gdd-option');
            if (!li) return;
            choose(li);
        });
        menu.addEventListener('mousemove', (event) => {
            const li = event.target.closest('.gdd-option');
            if (!li) return;
            const index = instance.options.indexOf(li);
            if (index >= 0 && index !== instance.activeIndex) highlight(index);
        });

        select.addEventListener('change', sync);
        select.addEventListener('focus', () => trigger.focus());
        const form = select.closest('form');
        if (form) {
            form.addEventListener('reset', () => setTimeout(sync, 0));
        }
        if (window.MutationObserver) {
            new MutationObserver(sync).observe(select, { attributes: true, attributeFilter: ['disabled'] });
        }

        sync();
        return instance;
    };

    const enhanceAll = (root = document) => {
        root.querySelectorAll('select:not([data-gdd-enhanced])').forEach(enhance);
    };

    document.addEventListener('click', (event) => {
        if (openInstance && !openInstance.wrap.contains(event.target)) closeAll();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && openInstance) closeInstance(openInstance, true);
    });
    window.addEventListener('resize', () => openInstance && closeAll());
    window.addEventListener('scroll', (event) => {
        if (!openInstance) return;
        if (openInstance.menu.contains(event.target)) return;
        closeAll();
    }, true);

    if (window.MutationObserver) {
        new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                mutation.addedNodes.forEach((node) => {
                    if (node.nodeType !== 1) return;
                    if (node.matches?.('select')) enhance(node);
                    node.querySelectorAll?.('select:not([data-gdd-enhanced])').forEach(enhance);
                });
            });
        }).observe(document.body, { childList: true, subtree: true });
    }

    window.GlobalDropdown = {
        enhance,
        enhanceAll,
        closeAll,
        refresh: (root = document) => {
            enhanceAll(root);
            instances.forEach((instance) => instance.select.dispatchEvent(new Event('gdd:refresh')));
            instances.forEach((instance) => {
                const option = instance.select.selectedIndex >= 0 ? instance.select.options[instance.select.selectedIndex] : null;
                instance.valueEl.textContent = option ? option.textContent.trim() : '';
                instance.trigger.classList.toggle('is-placeholder', !instance.select.value);
            });
        },
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => enhanceAll());
    } else {
        enhanceAll();
    }
})();
