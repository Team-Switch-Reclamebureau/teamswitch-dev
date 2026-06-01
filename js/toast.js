function createToast(message, type = 'info', duration = 5000) {
	const toastContainer = document.getElementById('toast-container');
	if (!toastContainer) {
		console.error('Toast container not found');
		return;
	}

	const toast = document.createElement('div');
	const toastIcon = document.createElement('span');
	toastIcon.className = 'toast-icon';
	switch (type) {
		case 'success':
			toast.classList.add('bg-white', 'success');
			break;
		case 'warning':
			toast.classList.add('bg-white', 'warning');
			break;
		case 'error':
			toast.classList.add('bg-white', 'error');
			break;

		default:
			toast.classList.add('bg-white', 'info');
			break;
	}
	toast.classList.add('toast');
	toast.textContent = message;

	toastContainer.appendChild(toast);
	toast.appendChild(toastIcon);

	if (duration) {
		toast.classList.add('auto-dismiss');
		toast.style.setProperty('--toast-duration', `${duration}ms`);
		toast.style.setProperty('--toast-delay', `${duration - 300}ms`);

		setTimeout(() => {
			toastContainer.removeChild(toast);
		}, duration); // Adjust duration as needed
	} else {
		// If sticky, do not auto-dismiss but show a close button
		const closeButton = document.createElement('button');
		closeButton.className =
			'btn btn--close btn--no-text btn--minimal toast-close';
		closeButton.setAttribute('data-icon', 'close');
		closeButton.onclick = () => {
			toastContainer.removeChild(toast);
		};
		toast.appendChild(closeButton);
		toast.classList.add('sticky');
	}
}

function createToastContainer() {
	const existingContainer = document.getElementById('toast-container');
	if (existingContainer) {
		return existingContainer;
	}

	const toastContainer = document.createElement('div');
	toastContainer.id = 'toast-container';
	toastContainer.className = 'toast-container';
	document.body.appendChild(toastContainer);
	return toastContainer;
}

document.addEventListener('DOMContentLoaded', () => {
	createToastContainer();
});
