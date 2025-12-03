import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach((link) => {
        link.addEventListener('click', (event) => {
            const href = link.getAttribute('href');

            if (!href || href === '#') {
                return;
            }

            const id = href.slice(1);
            const target = document.getElementById(id);

            if (!target) {
                return;
            }

            event.preventDefault();

            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start',
            });
        });
    });

    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('a.nav-link[href^="#"]');

    const setActiveLink = () => {
        let currentId = null;

        sections.forEach((section) => {
            const rect = section.getBoundingClientRect();

            if (rect.top <= 120 && rect.bottom >= 120) {
                currentId = section.id;
            }
        });

        navLinks.forEach((link) => {
            const href = link.getAttribute('href');
            const id = href ? href.slice(1) : null;

            if (id && id === currentId) {
                link.classList.add('text-emerald-300');
            } else {
                link.classList.remove('text-emerald-300');
            }
        });
    };

    window.addEventListener('scroll', setActiveLink, { passive: true });
    setActiveLink();
});
