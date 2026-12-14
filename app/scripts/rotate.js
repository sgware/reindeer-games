// Rotate regularly between these pages.
const rotatePages = [
	"drinks.php",
	"list.php",
	"list.php?naughty",
	"achievements.php"
];

// The index of the currently displayed page.
let rotateIndex = 0;

// Rotate regularly.
setInterval(() => {
	const rotateFrame = document.getElementById("rotate_frame");
	if(rotateFrame != null) {
		rotateIndex = (rotateIndex + 1) % rotatePages.length;
		rotateFrame.src = rotatePages[rotateIndex];
	}
}, 10000);