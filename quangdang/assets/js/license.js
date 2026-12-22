/* Licence: choosing a fact zooms the scan to where it is printed; choosing it again shows the whole page. */
(function () {
	document.querySelectorAll('[data-license]').forEach(function (root) {
		var view = root.querySelector('.license__view');
		var sheet = root.querySelector('.license__sheet');
		if (!view || !sheet) return;
		var spot = root.querySelector('.license__spot');
		var img = sheet.querySelector('img');
		var reset = root.querySelector('[data-license-reset]');
		var finds = Array.prototype.slice.call(root.querySelectorAll('.license__find'));
		var clamp = function (v, min, max) { return Math.min(max, Math.max(min, v)); };

		function show(active) {
			finds.forEach(function (b) {
				b.setAttribute('aria-pressed', String(b === active));
				b.closest('.license__row').classList.toggle('is-active', b === active);
			});
			view.classList.toggle('is-zoomed', !!active);
			reset.hidden = !active;
			if (!active) {
				sheet.style.transform = '';
				return;
			}
			img.sizes = '1600px'; // Fetch the sharp version only when someone zooms.
			var box = active.dataset.box.split(',').map(Number); // x, y, w, h in %
			var scale = clamp(88 / box[2], 1, 2.8);
			var x = clamp(50 - (box[0] + box[2] / 2) * scale, 100 - 100 * scale, 0);
			var y = clamp(50 - (box[1] + box[3] / 2) * scale, 100 - 100 * scale, 0);
			sheet.style.transform = 'translate(' + x + '%,' + y + '%) scale(' + scale + ')';
			['left', 'top', 'width', 'height'].forEach(function (p, i) { spot.style[p] = box[i] + '%'; });
			// On phones the scan sits above the list: bring it back if it has scrolled away.
			var top = view.getBoundingClientRect().top;
			var header = parseFloat(getComputedStyle(document.documentElement).scrollPaddingTop) || 0;
			if (top < header) window.scrollBy({ top: top - header, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
		}

		finds.forEach(function (b) {
			b.hidden = false;
			b.addEventListener('click', function () { show(b.getAttribute('aria-pressed') === 'true' ? null : b); });
		});
		reset.addEventListener('click', function () {
			var last = finds.filter(function (b) { return b.getAttribute('aria-pressed') === 'true'; })[0];
			show(null);
			if (last) last.focus({ preventScroll: true });
		});
		root.querySelector('[data-license-hint]').hidden = false;
	});
})();
