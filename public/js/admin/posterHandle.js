const posterInput = document.querySelector('#poster-input');
const posterPreview = document.querySelector('#poster-preview');
const posterError = document.querySelector('#image-error');
const deletePosterBtn = document.querySelector('.delete-image');
const defaultPoster = posterPreview.src;

posterInput.addEventListener('change', (e) => {
    const file = e.target.files[0];
    console.log(file);
    posterError.textContent = '';

    if (file) {
        if (!file.type.startsWith('image/')) {
            posterError.textContent = 'Please select an image file.';
            posterPreview.src = defaultPoster;
            return;
        }

        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
            posterError.textContent = 'File is too large (max 2MB).';
            posterPreview.src = defaultPoster;
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            posterPreview.src = e.target.result;
        }
        reader.onerror = function() {
            posterError.textContent = 'Error reading file.';
            posterPreview.src = defaultPoster;
        }
        reader.readAsDataURL(file);
        posterPreview.style.objectFit = 'cover'
        deletePosterBtn.style.display = 'block';
    } else {
        if (!posterPreview.src) posterPreview.src = defaultPoster;
    }
});