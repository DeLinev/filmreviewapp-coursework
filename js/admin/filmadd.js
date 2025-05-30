const posterInput = document.querySelector('#poster-input');
const posterPreview = document.querySelector('#poster-preview');
posterPreview.style.objectFit = 'contain'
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
            posterPreview.src = defaultPoster; // Reset to default if invalid file
            posterPreview.style.objectFit = 'contain';
            return;
        }

        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
            posterError.textContent = 'File is too large (max 2MB).';
            posterPreview.src = defaultPoster;
            posterPreview.style.objectFit = 'contain';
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

deletePosterBtn.addEventListener('click', (e) => {
    e.preventDefault();

    if (confirm('Are you sure you want to delete this poster?')) {
        posterPreview.src = defaultPoster;
        deletePosterBtn.style.display = 'none';
        posterPreview.style.objectFit = 'contain'
    }
})
