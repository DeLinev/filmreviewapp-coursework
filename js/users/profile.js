const avatarInput = document.getElementById('avatar-input');
const avatarPreview = document.getElementById('avatar-preview');
const avatarError = document.getElementById('avatar-error');
const deleteAvatarBtn = document.querySelector('.delete-image');
const defaultAvatar = avatarPreview.src;
const placeholderImage = "../../images/user_avatars/users_avatar_placeholder.png";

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
        deleteAvatarBtn.style.display = 'block';
    } else {
        if (!avatarPreview.src) avatarPreview.src = defaultAvatar;
    }
});

deleteAvatarBtn.addEventListener('click', (e) => {
    e.preventDefault();

    if (confirm('Are you sure you want to delete your avatar?')) {
        RequestAvatarDeletion();
        avatarPreview.src = placeholderImage;
        deleteAvatarBtn.style.display = 'none';
        avatarInput.value = '';
    }
})

function RequestAvatarDeletion() {
    console.log('Making request to delete avatar')
    let userId = GetUserId();
    fetch(`http://coursework/users/deleteAvatar?userId=${userId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => console.log(data));
}

function GetUserId() {
    let idInput = document.querySelector('#UserId');
    return idInput.value;
}