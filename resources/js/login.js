function initLogin() {
    const openBtn = document.getElementById('openForgotModal');
    const backdrop = document.getElementById('forgotModalBackdrop');
    const closeBtn = document.getElementById('forgotModalClose');
    const cancelBtn = document.getElementById('forgotCancelBtn');
    const form = document.getElementById('forgotPasswordForm');
    const emailInput = document.getElementById('forgotEmailInput');
    const errorEl = document.getElementById('forgotError');
    const successEl = document.getElementById('forgotSuccess');
    const submitBtn = document.getElementById('forgotSubmitBtn');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    if (!openBtn || !backdrop || !form) return;

    function openModal(e) {
        e.preventDefault();
        errorEl.textContent = '';
        successEl.hidden = true;
        successEl.innerHTML = '';
        backdrop.hidden = false;
        emailInput.focus();
    }

    function closeModal() {
        backdrop.hidden = true;
    }

    openBtn.addEventListener('click', openModal);
    closeBtn?.addEventListener('click', closeModal);
    cancelBtn?.addEventListener('click', closeModal);
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal();
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorEl.textContent = '';
        successEl.hidden = true;
        successEl.innerHTML = '';
        submitBtn.disabled = true;

        try {
            const res = await fetch('/forgot-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ email: emailInput.value.trim() }),
            });
            const data = await res.json();

            if (!res.ok) {
                errorEl.textContent = data?.errors?.email?.[0] || data?.message || 'Ошибка запроса';
                return;
            }

            successEl.hidden = false;
            const msgP = document.createElement('p');
            msgP.textContent = data.message || 'Готово!';
            successEl.appendChild(msgP);

            if (data.reset_url) {
                const link = document.createElement('a');
                link.href = data.reset_url;
                link.className = 'forgot-reset-link';
                link.textContent = 'Перейти к смене пароля →';
                successEl.appendChild(link);
            }
        } catch {
            errorEl.textContent = 'Ошибка соединения с сервером';
        } finally {
            submitBtn.disabled = false;
        }
    });
}

initLogin();
