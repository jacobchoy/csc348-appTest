const statusesUrl = document.getElementById('lavatory-list').dataset.statusesUrl;
const pollError = document.getElementById('poll-error');

async function refreshStatuses() {
    try {
        const response = await fetch(statusesUrl, { headers: { Accept: 'application/json' } });

        if (!response.ok) {
            throw new Error('Bad response');
        }

        const lavatories = await response.json();

        lavatories.forEach((lavatory) => {
            const card = document.querySelector(`[data-lavatory-id="${lavatory.id}"]`);
            if (!card) return;

            const badge = card.querySelector('.status');

            // only touch the badge if it changed, so screen readers don't repeat it every 5s
            if (badge.textContent.trim() !== lavatory.label) {
                badge.textContent = lavatory.label;
                badge.className = `status status-${lavatory.status}`;
            }

            card.querySelector('.wait-time').textContent = lavatory.wait_time_minutes;
            card.querySelector('.updated').textContent = lavatory.updated;
        });

        pollError.textContent = '';
    } catch {
        pollError.textContent = 'Could not get live lavatory updates. Trying again...';
    }
}

setInterval(refreshStatuses, 5000);
