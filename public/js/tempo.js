document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('[data-menu]');
    const sidebar = document.querySelector('#sidebar');
    menuButton?.addEventListener('click', () => {
        const open = sidebar.classList.toggle('is-open');
        menuButton.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', (event) => {
        if (sidebar?.classList.contains('is-open') && !sidebar.contains(event.target) && !menuButton?.contains(event.target)) {
            sidebar.classList.remove('is-open');
            menuButton?.setAttribute('aria-expanded', 'false');
        }
    });
    document.addEventListener('keydown', event => { if(event.key === 'Escape') { sidebar?.classList.remove('is-open'); menuButton?.setAttribute('aria-expanded','false'); } });
    document.querySelectorAll('[data-demo]').forEach(button => button.addEventListener('click', () => {
        document.querySelector('#email').value = button.dataset.demo + '@tempo.test';
        document.querySelector('#password').value = 'Tempo123!';
        document.querySelectorAll('[data-demo]').forEach(item => item.classList.toggle('selected', item === button));
    }));
    document.querySelector('[data-password-toggle]')?.addEventListener('click', event => {
        const field = document.querySelector('#password');
        const visible = field.type === 'password';
        field.type = visible ? 'text' : 'password';
        event.currentTarget.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });
    const targetForm = document.querySelector('[data-target-form]');
    function updateTargetPreview() {
        const [hours, minutes] = targetForm.querySelector('[name=target_time]').value.split(':').map(Number);
        const preparation = Number(targetForm.querySelector('[name=preparation_minutes]').value);
        const time = ((hours * 60 + minutes - preparation) % 1440 + 1440) % 1440;
        targetForm.querySelector('[data-target-preview]').textContent = String(Math.floor(time / 60)).padStart(2, '0') + ':' + String(time % 60).padStart(2, '0');
    }
    targetForm?.addEventListener('input', updateTargetPreview);
    const checklist = document.querySelector('[data-checklist]');
    checklist?.addEventListener('change', () => {
        document.querySelector('[data-check-count]').textContent = checklist.querySelectorAll('input[type=checkbox]:checked').length + '/4 selesai';
    });
    const toast = document.querySelector('#reminder-toast');
    const showReminder = () => { if (toast) toast.hidden = false; };
    document.querySelector('[data-test-reminder]')?.addEventListener('click', showReminder);
    document.querySelector('[data-dismiss-toast]')?.addEventListener('click', () => { toast.hidden = true; });
    function checkReminder() {
        const time = document.body.dataset.reminder;
        if (!time) return;
        const parts = new Intl.DateTimeFormat('en-GB', {timeZone: document.body.dataset.timezone, year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', hourCycle:'h23'}).formatToParts(new Date());
        const fields = Object.fromEntries(parts.map(part => [part.type,part.value]));
        const currentTime = fields.hour + ':' + fields.minute;
        const storageKey = 'tempo-reminder-' + document.body.dataset.user + '-' + fields.year + fields.month + fields.day + '-' + time;
        try {
            if (currentTime === time && !localStorage.getItem(storageKey)) { showReminder(); localStorage.setItem(storageKey, '1'); }
        } catch { if(currentTime === time) showReminder(); }
    }
    checkReminder();
    if(document.body.dataset.reminder) setInterval(checkReminder, 15000);
});
