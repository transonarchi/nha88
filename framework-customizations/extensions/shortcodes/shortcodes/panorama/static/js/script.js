window.addEventListener('DOMContentLoaded', function(){
	const observer = new IntersectionObserver(entries => {
		entries.forEach(entry => {
			if (entry.isIntersecting && !entry.target.dataset.loaded) {
				entry.target.dataset.loaded = true;
				new PhotoSphereViewer.Viewer({
					container: entry.target,
					panorama: entry.target.dataset.src,
					navbar: ['zoom','move','fullscreen'],
					defaultZoomLvl: 0
				});
			}
		});
	});

	document.querySelectorAll('.panorama-viewer').forEach(el => observer.observe(el));
});
