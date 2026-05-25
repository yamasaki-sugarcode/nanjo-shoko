window.addEventListener('load', function () {
	const loading = document.getElementById('shouhinken-loading');

	if (!loading) return;

	setTimeout(function () {
		loading.classList.add('is-hidden');

		setTimeout(function () {
			loading.style.display = 'none';
		}, 700);
	}, 500);
});

document.addEventListener('DOMContentLoaded', function () {
	const pageTop = document.querySelector('.shouhinken-pagetop');
	const mv = document.querySelector('.shouhinken-mv');

	if (!pageTop) return;

	function togglePageTop() {
		const scrollY = window.scrollY;

		if (mv) {
			const mvBottom = mv.offsetTop + mv.offsetHeight;

			if (scrollY > mvBottom - 100) {
				pageTop.classList.add('is-show');
			} else {
				pageTop.classList.remove('is-show');
			}
		} else {
			if (scrollY > 300) {
				pageTop.classList.add('is-show');
			} else {
				pageTop.classList.remove('is-show');
			}
		}
	}

	window.addEventListener('scroll', togglePageTop);
	window.addEventListener('load', togglePageTop);
	togglePageTop();
});

const pageTop = document.querySelector('.shouhinken-pagetop');

if (pageTop) {
	pageTop.addEventListener('click', function(e) {
		e.preventDefault();
		window.scrollTo({
			top: 0,
			behavior: 'smooth'
		});
	});
}
