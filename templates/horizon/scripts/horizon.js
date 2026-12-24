function ppToggleImageInfo() {
	var box = document.getElementById('image-info');
	if (!box) {
		return false;
	}
	box.style.display = (box.style.display === 'none' || box.style.display === '') ? 'block' : 'none';
	return false;
}
