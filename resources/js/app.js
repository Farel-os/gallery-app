import './bootstrap';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

const postForm = async (form) => {
	const response = await fetch(form.action, {
		method: 'POST',
		headers: {
			'X-CSRF-TOKEN': csrfToken || '',
			Accept: 'application/json',
		},
		body: new FormData(form),
		credentials: 'same-origin',
	});

	return response;
};

const handleLike = () => {
	const likeForm = document.querySelector('[data-like-form]');
	if (!likeForm) return;

	likeForm.addEventListener('submit', async (event) => {
		event.preventDefault();

		const response = await postForm(likeForm);
		if (!response.ok) {
			alert('Gagal memproses like.');
			return;
		}

		const data = await response.json();
		const countEl = document.querySelector('[data-likes-count]');
		const textEl = likeForm.querySelector('[data-like-text]');
		const iconEl = likeForm.querySelector('[data-like-icon]');

		if (countEl) {
			countEl.textContent = `${data.likesCount} likes`;
		}

		if (textEl) {
			textEl.textContent = data.hasLiked ? 'Unlike' : 'Like';
		}

		if (iconEl) {
			iconEl.setAttribute('fill', data.hasLiked ? 'currentColor' : 'none');
		}
	});
};

const handleComment = () => {
	const commentForm = document.querySelector('[data-comment-form]');
	if (!commentForm) return;

	commentForm.addEventListener('submit', async (event) => {
		event.preventDefault();

		const response = await postForm(commentForm);
		if (!response.ok) {
			alert('Gagal mengirim komentar.');
			return;
		}

		const data = await response.json();
		const listEl = document.querySelector('[data-comment-list]');
		const emptyEl = document.querySelector('[data-comment-empty]');
		const inputEl = commentForm.querySelector('[data-comment-input]');

		if (emptyEl) {
			emptyEl.classList.add('hidden');
		}

		if (listEl && data.comment) {
			const itemEl = document.createElement('li');
			itemEl.className = 'rounded-2xl border border-slate-100 bg-slate-50 p-4';

			const headerEl = document.createElement('div');
			headerEl.className = 'flex items-center justify-between text-xs text-slate-500';

			const userEl = document.createElement('strong');
			userEl.className = 'text-slate-700';
			userEl.textContent = data.comment.username || 'User';

			const dateEl = document.createElement('span');
			dateEl.textContent = data.comment.date || '';

			headerEl.appendChild(userEl);
			headerEl.appendChild(dateEl);

			const bodyEl = document.createElement('p');
			bodyEl.className = 'mt-2 text-sm text-slate-700';
			bodyEl.textContent = data.comment.text || '';

			itemEl.appendChild(headerEl);
			itemEl.appendChild(bodyEl);

			listEl.prepend(itemEl);
		}

		if (inputEl) {
			inputEl.value = '';
		}
	});
};

document.addEventListener('DOMContentLoaded', () => {
	handleLike();
	handleComment();
});
