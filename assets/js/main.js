document.addEventListener('DOMContentLoaded', () => {
    // Mobile Navigation Toggle
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    // Back to Top Button
    const backToTop = document.getElementById('backToTop');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.style.display = 'block';
        } else {
            backToTop.style.display = 'none';
        }
    });

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Client-side Form Validation
    const contactForm = document.querySelector('form');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            const email = contactForm.querySelector('input[type="email"]').value;
            const name = contactForm.querySelector('input[name="name"]').value;
            
            if (name.length < 2) {
                e.preventDefault();
                alert('Por favor, insira um nome válido.');
                return;
            }
            
            if (!email.includes('@')) {
                e.preventDefault();
                alert('Por favor, insira um e-mail válido.');
                return;
            }
        });
    }

    // Abas (página Desenvolvimento do Projeto). Sem JavaScript, todas as sprints aparecem em sequência.
    document.querySelectorAll('[data-tabs]').forEach((tabs) => {
        const tabButtons = Array.from(tabs.querySelectorAll('[role="tab"]'));
        const panels = tabButtons.map((btn) => document.getElementById(btn.getAttribute('aria-controls')));

        const selectTab = (index, moveFocus) => {
            tabButtons.forEach((btn, i) => {
                const selected = i === index;
                btn.setAttribute('aria-selected', selected ? 'true' : 'false');
                btn.tabIndex = selected ? 0 : -1;
                panels[i].hidden = !selected;
            });
            if (moveFocus) {
                tabButtons[index].focus();
            }
        };

        tabButtons.forEach((btn, i) => {
            btn.addEventListener('click', () => selectTab(i, false));
            btn.addEventListener('keydown', (e) => {
                const last = tabButtons.length - 1;
                const keys = {
                    ArrowRight: i === last ? 0 : i + 1,
                    ArrowLeft: i === 0 ? last : i - 1,
                    Home: 0,
                    End: last,
                };
                if (e.key in keys) {
                    e.preventDefault();
                    selectTab(keys[e.key], true);
                }
            });
        });

        const initial = tabButtons.findIndex((btn) => btn.getAttribute('aria-selected') === 'true');
        selectTab(initial === -1 ? 0 : initial, false);
        tabs.classList.add('is-ready');
    });

    // Links como #sprint-2 e #ata-1 abrem a aba ou a ata correspondente antes da rolagem
    const hashToId = (hash) => {
        try {
            return decodeURIComponent(hash.replace(/^#/, ''));
        } catch (err) {
            return '';
        }
    };

    const revealTarget = (id) => {
        const target = id ? document.getElementById(id) : null;
        if (!target) {
            return null;
        }
        if (target.getAttribute('role') === 'tabpanel') {
            const tab = document.querySelector(`[role="tab"][aria-controls="${id}"]`);
            if (tab) {
                tab.click();
            }
        } else if (target.tagName === 'DETAILS') {
            target.open = true;
        }
        return target;
    };

    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href^="#"]');
        if (link) {
            revealTarget(hashToId(link.getAttribute('href')));
        }
    });

    // Ao chegar pela URL (ex.: desenvolvimento-projeto.php#sprint-1), a aba estava oculta na rolagem inicial
    const targetFromUrl = revealTarget(hashToId(window.location.hash));
    if (targetFromUrl && targetFromUrl.getAttribute('role') === 'tabpanel') {
        targetFromUrl.scrollIntoView();
    }
});