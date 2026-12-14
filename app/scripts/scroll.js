// Slowly scroll to the bottom of the page over 10 seconds, in case the whole
// page does not fit on the screen at one time. Does nothing if it all fits.
const scrollDuration = 10000;

window.addEventListener("load", () => {
	const distance = document.documentElement.scrollHeight - window.innerHeight;
	if(distance <= 0)
		return;
	const start = Date.now();
	const timer = setInterval(() => {
		const progress = Math.min((Date.now() - start) / scrollDuration, 1);
		window.scrollTo(0, distance * progress);
		if(progress >= 1)
			clearInterval(timer);
	}, 20);
});
