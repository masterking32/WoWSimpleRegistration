(() => {
    'use strict';

    const messages = document.body.dataset;
    const icon = name => {
        const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        const use = document.createElementNS(svg.namespaceURI, 'use');
        svg.setAttribute('class', 'icon');
        svg.setAttribute('aria-hidden', 'true');
        use.setAttribute('href', '#portal-' + name);
        svg.append(use);
        return svg;
    };

    const menu = document.querySelector('.menu-toggle');
    const nav = document.getElementById('nav-tab');
    const tabs = Array.from(nav.querySelectorAll('[role="tab"]'));
    const activeTab = () => tabs.find(tab => tab.getAttribute('aria-selected') === 'true');
    const panelFor = tab => document.getElementById(tab.getAttribute('aria-controls'));
    const bar = nav.parentElement;
    const mobile = () => bar.classList.contains('compact');
    const setMenu = open => {
        menu.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('is-open', open);
        if (open) activeTab().focus();
    };

    function activate(tab, focusPanel = false) {
        for (const item of tabs) {
            item.setAttribute('aria-selected', String(item === tab));
            item.tabIndex = item === tab ? 0 : -1;
            panelFor(item).hidden = item !== tab;
        }
        if (focusPanel) {
            setMenu(false);
            panelFor(tab).focus();
        }
    }

    document.body.classList.add('interactive');
    const syncNavigation = () => {
        // Measure the actual translated tabs once the font and optional items are known.
        const focusedTab = nav.contains(document.activeElement);
        const focusedMenu = document.activeElement === menu;
        const small = window.matchMedia('(max-width: 990px)').matches;
        bar.classList.toggle('compact', small);
        const sidebar = getComputedStyle(nav).flexDirection === 'column';
        if (!small && !sidebar && tabs.at(-1).offsetTop !== tabs[0].offsetTop) {
            bar.classList.add('compact');
        }
        nav.setAttribute('aria-orientation', mobile() || sidebar ? 'vertical' : 'horizontal');
        if (!mobile()) {
            setMenu(false);
            if (focusedMenu) activeTab().focus();
        } else if (focusedTab && !nav.classList.contains('is-open')) {
            menu.focus();
        }
    };
    syncNavigation();
    document.fonts.ready.then(syncNavigation);
    window.addEventListener('resize', syncNavigation);
    const feedback = document.querySelector('.wsr-form .alert');
    // Keep existing theme links to account, connection and status pages usable.
    const hashTab = () => {
        let name = location.hash.replace(/^#(nav-|pills-)?/, '');
        if (name === 'connect') name = 'howtoconnect';
        if (name === 'server-status') name = 'serverstatus';
        return tabs.find(tab => tab.hash === '#nav-' + name) || tabs[0];
    };
    activate(feedback ? tabs[0] : hashTab());

    menu.addEventListener('click', () => setMenu(!nav.classList.contains('is-open')));
    function dismissMenu(event) {
        if (nav.classList.contains('is-open') && !menu.contains(event.target) && !nav.contains(event.target)) {
            setMenu(false);
        }
    }
    document.addEventListener('click', dismissMenu);
    document.addEventListener('focusin', dismissMenu);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            setMenu(false);
            menu.focus();
        }
    });
    document.querySelectorAll('[role="tab"], [data-panel]').forEach(link => {
        link.addEventListener('click', event => {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const tab = tabs.find(item => item.hash === link.hash);
            activate(tab, mobile() || link.hasAttribute('data-panel'));
            if (location.hash !== tab.hash) history.pushState(null, '', tab.hash);
        });
    });
    window.addEventListener('hashchange', () => activate(hashTab()));
    nav.addEventListener('keydown', event => {
        const rtl = document.documentElement.dir === 'rtl';
        const index = tabs.indexOf(event.target);
        let next;
        switch (event.key) {
            case 'Home': next = 0; break;
            case 'End': next = tabs.length - 1; break;
            case 'ArrowLeft': next = index + (rtl ? 1 : -1); break;
            case 'ArrowRight': next = index + (rtl ? -1 : 1); break;
            case 'ArrowUp': if (nav.getAttribute('aria-orientation') !== 'vertical') return; next = index - 1; break;
            case 'ArrowDown': if (nav.getAttribute('aria-orientation') !== 'vertical') return; next = index + 1; break;
            case ' ': event.preventDefault(); event.target.click(); return;
            default: return;
        }
        event.preventDefault();
        const tab = tabs[(next + tabs.length) % tabs.length];
        activate(tab);
        tab.focus();
        history.replaceState(null, '', tab.hash);
    });

    document.querySelectorAll('[data-toggle="modal"]').forEach(trigger => {
        const dialog = document.querySelector(trigger.dataset.target);
        trigger.addEventListener('click', () => {
            dialog.showModal();
            const field = dialog.querySelector('.alert, input:not([type="hidden"]), select, .wsr-table');
            (field || dialog.querySelector('.close')).focus();
        });
    });
    document.querySelectorAll('dialog').forEach(dialog => {
        dialog.addEventListener('click', event => {
            if (event.target === dialog || event.target.closest('[data-dismiss="modal"]')) dialog.close();
        });
    });

    document.querySelectorAll('.wsr-field input').forEach(input => {
        if (input.name === 'captcha') return;
        const field = document.createElement('div');
        field.className = 'input-wrap';
        input.before(field);
        field.append(icon(input.type === 'password' ? 'lock' : input.type === 'email' ? 'mail' : 'user'), input);
        if (input.type !== 'password') return;
        const toggle = document.createElement('button');
        toggle.type = 'button';
        toggle.className = 'reveal';
        toggle.setAttribute('aria-controls', input.id);
        toggle.setAttribute('aria-label', messages.show);
        toggle.append(icon('eye'));
        toggle.addEventListener('click', () => {
            const showing = input.type === 'password';
            input.type = showing ? 'text' : 'password';
            toggle.setAttribute('aria-label', showing ? messages.hide : messages.show);
            toggle.replaceChildren(icon(showing ? 'blind' : 'eye'));
        });
        field.append(toggle);
    });

    const actionIcons = {
        '#changepassword-modal': 'key', '#restorepassword-modal': 'restore',
        '#e2fa-modal': 'shield', '#vote-modal': 'vote'
    };
    document.querySelectorAll('#nav-register [data-target]').forEach(button => {
        button.prepend(icon(actionIcons[button.dataset.target]));
    });
    document.querySelector('#wsr-register [type="submit"]').append(icon('arrow'));

    document.querySelectorAll('[data-copy]').forEach(button => {
        button.hidden = false;
        const status = document.createElement('span');
        status.className = 'copy-status';
        status.setAttribute('role', 'status');
        button.after(status);
        let timeout;
        button.addEventListener('click', async () => {
            clearTimeout(timeout);
            try {
                await navigator.clipboard.writeText(button.dataset.copy);
                status.textContent = messages.copied;
            } catch {
                const range = document.createRange();
                range.selectNodeContents(button.previousElementSibling);
                const selection = window.getSelection();
                selection.removeAllRanges();
                selection.addRange(range);
                status.textContent = messages.copyError;
            }
            timeout = setTimeout(() => { status.textContent = ''; }, 3200);
        });
    });

    document.querySelectorAll('.wsr-form input[autocomplete="new-password"]').forEach(function (input) {
        const hint = document.getElementById(input.getAttribute('aria-describedby'));
        input.addEventListener('input', function () {
            const tooShort = Array.from(input.value).length < input.minLength;
            const tooLong = new TextEncoder().encode(input.value).length > input.maxLength;
            input.setCustomValidity(tooShort || tooLong ? hint.textContent : '');
        });
    });

    const controls = document.querySelector('.art-controls');
    if (controls) {
        const motion = controls.querySelector('.motion');
        const video = document.querySelector('.backdrop');
        const counter = controls.querySelector('.art-count');
        const stopVideo = () => {
            if (!video) return;
            video.pause();
            video.hidden = true;
            motion.setAttribute('aria-pressed', 'false');
        };
        if (video) {
            motion.addEventListener('click', async () => {
                if (!video.paused) return stopVideo();
                if (!video.src) video.src = video.dataset.src;
                try {
                    await video.play();
                    if (video.paused) return;
                    video.hidden = false;
                    motion.setAttribute('aria-pressed', 'true');
                } catch {
                    stopVideo();
                }
            });
            video.addEventListener('error', () => {
                stopVideo();
                motion.hidden = true;
            });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stopVideo();
            });
        }
        if (counter) {
            const art = document.querySelector('.landscape');
            const images = JSON.parse(art.dataset.images);
            let index = 0;
            const updateCount = () => {
                counter.textContent = (index + 1) + ' / ' + images.length;
            };
            controls.querySelectorAll('[data-step]').forEach(button => {
                button.addEventListener('click', () => {
                    stopVideo();
                    index = (index + Number(button.dataset.step) + images.length) % images.length;
                    art.src = images[index];
                    updateCount();
                });
            });
            updateCount();
        }
        controls.hidden = false;
    }

    const retry = feedback?.closest('dialog');
    if (retry) {
        const trigger = document.querySelector('[data-target="#' + retry.id + '"]');
        trigger.focus();
        trigger.click();
    } else {
        feedback?.focus();
    }
})();
