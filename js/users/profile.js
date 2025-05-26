const avatarInput = document.getElementById('avatar-input');
const avatarPreview = document.getElementById('avatar-preview');
const avatarError = document.getElementById('avatar-error');

const defaultAvatar = 'https://placehold.co/128x128/E0E0E0/B0B0B0?text=Avatar';

avatarInput.addEventListener('change', function(event) {
    const file = event.target.files[0];
    console.log(file);
    avatarError.textContent = '';

    if (file) {
        if (!file.type.startsWith('image/')) {
            avatarError.textContent = 'Please select an image file.';
            avatarPreview.src = defaultAvatar; // Reset to default if invalid file
            return;
        }

        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
            avatarError.textContent = 'File is too large (max 2MB).';
            avatarPreview.src = defaultAvatar;
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            avatarPreview.src = e.target.result;
        }
        reader.onerror = function() {
            avatarError.textContent = 'Error reading file.';
            avatarPreview.src = defaultAvatar;
        }
        reader.readAsDataURL(file);
    } else {
        if (!avatarPreview.src) avatarPreview.src = defaultAvatar;
    }
});