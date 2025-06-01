const form = document.querySelector('form');
const successDiv = document.querySelector('.success');
const errorDiv = document.querySelector('.errors');

let input = document.querySelector('#birthdate');
form.addEventListener('submit', (e) => {
    e.preventDefault();
    const formData = new FormData(form);

    fetch('http://coursework/admin/genreAddAsync', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
        .then(response => response.json())
        .then(data => HandleAddGenreRequest(data))
        .catch(error => console.error('Fetch error:', error));
});

function HandleAddGenreRequest(data) {
    console.log(data);
    successDiv.innerHTML = '';
    errorDiv.innerHTML = '';

    if (data.isSuccess) {
        successDiv.textContent = "Genre was successfully created";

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