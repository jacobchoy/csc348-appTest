document.querySelectorAll('.comment-form').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        // stop the normal form submit so the page doesn't reload
        event.preventDefault();

        const error = form.querySelector('.comment-error');
        const list = form.closest('section').querySelector('.comment-list');
        error.textContent = '';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new FormData(form),
            });
            const data = await response.json();

            if (!response.ok) {
                error.textContent = data.errors?.body?.[0] ?? 'Could not post your comment.';
                return;
            }

            list.insertAdjacentHTML('beforeend', data.html);
            form.reset();
        } catch {
            error.textContent = 'Could not post your comment. Please try again.';
        }
    });
});
