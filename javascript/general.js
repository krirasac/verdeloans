// General site JavaScript
// Realtime date + time: updates an element with id="clock" every second.
const clockFormatter = new Intl.DateTimeFormat(undefined, {
	dateStyle: 'medium',
	timeStyle: 'medium'
});

function updateClock() {
	const el = document.getElementById('clock');
	if (!el) return; // nothing to do
	el.textContent = clockFormatter.format(new Date());
}

document.addEventListener('DOMContentLoaded', function () {
	updateClock();
	setInterval(updateClock, 1000);
});
