document.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.matches('[data-review]')) return;
    event.preventDefault();
    const button = form.querySelector('button');
    const message = form.querySelector('[data-review-message]');
    button.disabled = true;
    try {
        const response = await fetch(form.action, {method: 'POST', body: new FormData(form), headers: {Accept: 'application/json'}});
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Ulasan gagal dikirim.');
        const notice = document.createElement('p');
        notice.className = 'text-success';
        notice.textContent = result.message;
        form.closest('details').replaceWith(notice);
    } catch (error) {
        message.textContent = error.message;
        button.disabled = false;
    }
});
