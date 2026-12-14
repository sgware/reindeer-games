// Rotate regularly between these pages.
const rotatePages = [
	"drinks.php",
	"list.php",
	"list.php?naughty",
	"achievements.php"
];

// The index of the currently displayed page.
let rotateIndex = 0;

// There are two frames stacked on top of each other. The next page loads in
// the hidden frame, then fades in over the current one.
let rotateFront = 0;

// Rotate regularly.
setInterval(() => {
	const frames = document.querySelectorAll("body.rotate iframe");
	if(frames.length == 2) {
		rotateIndex = (rotateIndex + 1) % rotatePages.length;
		const oldFrame = frames[rotateFront];
		rotateFront = 1 - rotateFront;
		const newFrame = frames[rotateFront];
		newFrame.onload = () => {
			newFrame.classList.add("front");
			oldFrame.classList.remove("front");
		};
		newFrame.src = rotatePages[rotateIndex];
	}
}, 10000);