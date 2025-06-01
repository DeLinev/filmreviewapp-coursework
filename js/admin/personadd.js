const form = document.querySelector('form');
const successDiv = document.querySelector('.success');
const errorDiv = document.querySelector('.errors');

let input = document.querySelector('#birthdate');
form.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    fetch('http://coursework/admin/personAddAsync', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
        .then(response => response.json())
        .then(data => HandleAddPersonRequest(data))
        .catch(error => console.error('Fetch error:', error));
});

function HandleAddPersonRequest(data) {
    console.log(data);
    successDiv.innerHTML = '';
    errorDiv.innerHTML = '';

    if (data.isSuccess) {
        successDiv.textContent = "Person was successfully created";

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


// handle poster delete
const deletePosterButton = document.querySelector('.delete-image');
const placeholderImage = "../../images/film_posters/poster_placeholder.png";
const posterInputEl = document.querySelector('#poster-input');

deletePosterButton.addEventListener('click', (e) => {
    e.preventDefault();

    if (confirm('Are you sure you want to delete this poster?')) {
        posterPreview.src = placeholderImage;
        deletePosterButton.style.display = 'none';
        posterInputEl.value = '';
    }
});