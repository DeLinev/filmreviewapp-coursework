// handle form submit
const form = document.querySelector('form');
const successDiv = document.querySelector('.success');
const errorDiv = document.querySelector('.errors');

form.addEventListener('submit', (e) => {
    e.preventDefault();
    const personId = GetPersonId();
    const formData = new FormData(form);

    fetch(`http://coursework/admin/personUpdateAsync?personId=${personId}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
        .then(response => response.json())
        .then(data => HandleUpdatePersonRequest(data))
        .catch(error => console.error('Fetch error:', error));
});

function HandleUpdatePersonRequest(data) {
    console.log(data);
    successDiv.innerHTML = '';
    errorDiv.innerHTML = '';

    if (data.isSuccess) {
        successDiv.textContent = "Person was successfully updated";

        successDiv.classList.remove('flash-success');
        void successDiv.offsetWidth;
        successDiv.classList.add('flash-success');
    } else {
        for (let error in data.errors) {
            errorDiv.innerHTML += data.errors[error] + "<br>"
        }

        errorDiv.classList.remove('flash-success');
        void errorDiv.offsetWidth;
        errorDiv.classList.add('flash-success');
    }
}

// handle delete poster
const deletePosterButton = document.querySelector('.delete-image');
const placeholderImage = "../../images/film_posters/poster_placeholder.png";
const posterInputEl = document.querySelector('#poster-input');

deletePosterButton.addEventListener('click', (e) => {
    e.preventDefault();

    if (confirm('Are you sure you want to delete this profile picture?')) {
        RequestPosterDeletion();
        posterPreview.src = placeholderImage;
        deletePosterButton.style.display = 'none';
        posterInputEl.value = '';
    }
});

function RequestPosterDeletion() {
    console.log('deleting poster...');
    let personId = GetPersonId();
    fetch(`http://coursework/admin/deletePersonPoster?personId=${personId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => console.log(data));
}

function GetPersonId() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get('id');
}