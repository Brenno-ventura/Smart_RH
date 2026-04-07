// ── Live Clock ─────────────────────────────────────────────────────────────
function updateClock() {
    const el = document.getElementById('live-clock');
    if (!el) return;
    const now = new Date();
    el.textContent = now.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
setInterval(updateClock, 1000);
updateClock();

// ── AJAX Clock-in ──────────────────────────────────────────────────────────
const clockBtn = document.getElementById('clock-btn');
if (clockBtn) {
    clockBtn.addEventListener('click', async () => {
        clockBtn.disabled = true;
        clockBtn.textContent = 'Registrando…';

        try {
            const res = await fetch('/work-log/clock', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
            });

            const data = await res.json();

            if (!res.ok) {
                showToast(data.error || 'Erro ao registrar ponto.', 'error');
                clockBtn.disabled = false;
                clockBtn.textContent = clockBtn.dataset.label;
                return;
            }

            // Atualiza a timeline
            updateTimeline(data);

            // Atualiza o botão
            if (data.is_complete) {
                clockBtn.disabled = true;
                clockBtn.textContent = 'Jornada concluída ✓';
            } else {
                clockBtn.textContent = data.next_action_label;
                clockBtn.dataset.label = data.next_action_label;
                clockBtn.disabled = false;
            }

            // Atualiza badge de status
            const statusBadge = document.getElementById('status-badge');
            if (statusBadge) {
                statusBadge.textContent = data.status_label;
                statusBadge.className = 'badge badge-' + data.status_color;
            }

            // Atualiza horas trabalhadas
            const workedEl = document.getElementById('worked-today');
            if (workedEl) workedEl.textContent = data.worked_human;

            showToast('Ponto registrado com sucesso!', 'success');

        } catch (e) {
            showToast('Erro de conexão. Tente novamente.', 'error');
            clockBtn.disabled = false;
            clockBtn.textContent = clockBtn.dataset.label;
        }
    });
}

function updateTimeline(data) {
    const fields = ['clock_in', 'lunch_out', 'lunch_in', 'clock_out'];
    fields.forEach((field, i) => {
        const dot  = document.getElementById('step-dot-' + i);
        const time = document.getElementById('step-time-' + i);
        const step = document.getElementById('step-' + i);
        if (!step) return;

        if (data[field]) {
            step.classList.add('done');
            step.classList.remove('current');
            if (time) time.textContent = data[field];
            if (dot)  dot.textContent = '✓';
        } else if (data.next_action === field) {
            step.classList.add('current');
        }
    });
}

// ── Toast Notifications ────────────────────────────────────────────────────
function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container') || createToastContainer();
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.textContent = message;
    container.appendChild(toast);
    requestAnimationFrame(() => toast.classList.add('show'));
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

function createToastContainer() {
    const div = document.createElement('div');
    div.id = 'toast-container';
    div.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
    document.body.appendChild(div);

    const style = document.createElement('style');
    style.textContent = `
        .toast {
            padding: 12px 18px; border-radius: 8px; font-size: 14px; font-weight: 500;
            box-shadow: 0 4px 16px rgba(0,0,0,.12);
            transform: translateX(120%); transition: transform .3s ease;
            max-width: 320px;
        }
        .toast.show { transform: translateX(0); }
        .toast-success { background: #fff; border: 1px solid #d1fae5; color: #047857; border-left: 4px solid #10b981; }
        .toast-error   { background: #fff; border: 1px solid #fee2e2; color: #dc2626; border-left: 4px solid #ef4444; }
    `;
    document.head.appendChild(style);
    return div;
}

// ── Edit Work Log Modal ────────────────────────────────────────────────────
function openEditModal(id, clockIn, lunchOut, lunchIn, clockOut) {
    document.getElementById('edit-modal').style.display = 'flex';
    document.getElementById('edit-form').action = '/work-logs/' + id;
    document.getElementById('edit-clock-in').value  = clockIn  || '';
    document.getElementById('edit-lunch-out').value = lunchOut || '';
    document.getElementById('edit-lunch-in').value  = lunchIn  || '';
    document.getElementById('edit-clock-out').value = clockOut || '';
}

function closeEditModal() {
    document.getElementById('edit-modal').style.display = 'none';
}
