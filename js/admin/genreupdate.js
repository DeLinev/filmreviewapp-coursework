const form = document.querySelector('form');
const successDiv = document.querySelector('.success');
const errorDiv = document.querySelector('.errors');

form.addEventListener('submit', (e) => {
    e.preventDefault();
    const genreId = GetGenreId();
    const formData = new FormData(form);

    fetch(`http://coursework/admin/genreUpdateAsync?genreId=${genreId}`, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
        .then(response => response.json())
        .then(data => HandleUpdateGenreRequest(data))
        .catch(error => console.error('Fetch error:', error));
});

function HandleUpdateGenreRequest(data) {
    console.log(data);
    successDiv.innerHTML = '';
    errorDiv.innerHTML = '';

    if (data.isSuccess) {
        successDiv.textContent = "Genre was successfully updated";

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

function GetGenreId() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get('id');
}