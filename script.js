document.addEventListener('DOMContentLoaded', () => {
    const noticeContainer = document.getElementById('notice-container');
    const searchInput = document.getElementById('search-input');
    const backToTopButton = document.getElementById('back-to-top-btn');
    const charLimit = 240;

    function initialiseReadMore() {
        document.querySelectorAll('.notice-content').forEach((notice) => {
            if (notice.dataset.processed || notice.textContent.length <= charLimit) return;

            const fullText = notice.textContent.trim();
            const shortenedText = `${fullText.slice(0, charLimit).trimEnd()}…`;
            const toggle = document.createElement('button');

            notice.textContent = shortenedText;
            notice.dataset.processed = 'true';
            toggle.type = 'button';
            toggle.className = 'read-more-link';
            toggle.textContent = 'Read more';
            toggle.setAttribute('aria-expanded', 'false');

            toggle.addEventListener('click', () => {
                const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
                notice.textContent = isExpanded ? shortenedText : fullText;
                toggle.textContent = isExpanded ? 'Read more' : 'Show less';
                toggle.setAttribute('aria-expanded', String(!isExpanded));
            });

            notice.insertAdjacentElement('afterend', toggle);
        });
    }

    function filterNotices() {
        if (!noticeContainer || !searchInput) return;

        const query = searchInput.value.trim().toLocaleLowerCase();
        const notices = [...noticeContainer.querySelectorAll('.notice-card:not(.empty-state)')];
        let visibleNotices = 0;

        notices.forEach((notice) => {
            const matches = notice.textContent.toLocaleLowerCase().includes(query);
            notice.hidden = !matches;
            if (matches) visibleNotices += 1;
        });

        let emptyState = document.getElementById('client-search-empty');
        if (query && notices.length && visibleNotices === 0) {
            if (!emptyState) {
                emptyState = document.createElement('p');
                emptyState.id = 'client-search-empty';
                emptyState.className = 'search-summary';
                emptyState.textContent = 'No matching announcements on this page.';
                noticeContainer.appendChild(emptyState);
            }
        } else if (emptyState) {
            emptyState.remove();
        }
    }

    function printNotice(button) {
        const card = button.closest('.notice-card');
        if (!card) return;

        card.classList.add('printing');
        window.print();
    }

    initialiseReadMore();

    document.querySelectorAll('.print-btn').forEach((button) => {
        button.addEventListener('click', () => printNotice(button));
    });

    window.addEventListener('afterprint', () => {
        document.querySelectorAll('.notice-card.printing').forEach((card) => card.classList.remove('printing'));
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterNotices);
    }

    if (backToTopButton) {
        const updateBackToTopVisibility = () => {
            backToTopButton.classList.toggle('is-visible', window.scrollY > 280);
        };

        window.addEventListener('scroll', updateBackToTopVisibility, { passive: true });
        updateBackToTopVisibility();
        backToTopButton.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
});
