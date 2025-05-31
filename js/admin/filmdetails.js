const addGenreButton = document.querySelector('#addgenre-btn');
const genreSelect = document.querySelector('#genre-select');
const genreTable = document.querySelector('#genres-table')
const genreErrorSpan = document.querySelector('#genre-error');
const genreDeleteButtons = document.querySelectorAll('.delete-genre-button');

addGenreButton.addEventListener('click', (e) => {
    let genreId = parseInt(genreSelect.value);
    let genreName = genreSelect.options[genreSelect.selectedIndex].textContent;
    let filmId = parseInt(GetFilmId());

    fetch(`http://coursework/admin/addGenreToFilm`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            filmId,
            genreId,
        })
    })
        .then(response => response.json())
        .then(data => HandleAddGenre(data, genreId, genreName))
        .catch(error => console.error('Fetch error:', error));
});

function HandleAddGenre(data, genreId, genreName) {
    genreErrorSpan.textContent = '';

    if (data.isSuccess) {
        AddGenreRow(genreId, genreName);
    }
    else {
        genreErrorSpan.textContent = 'Error occurred. Most likely this genre already exists'

        genreErrorSpan.classList.remove('flash-success');
        void genreErrorSpan.offsetWidth;
        genreErrorSpan.classList.add('flash-success');
    }
}

for (let genreDeleteButton of genreDeleteButtons) {
    genreDeleteButton.addEventListener('click', GenreDeleteBtnClickHandler)
}

function GenreDeleteBtnClickHandler() {
    let genreId = parseInt(this.dataset.id);
    let filmId = parseInt(GetFilmId());

    fetch(`http://coursework/admin/removeGenreFromFilm`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            filmId,
            genreId,
        })
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error('Fetch error:', error));

    DeleteRowByGenreId(genreId);
}

function DeleteRowByGenreId(genreId) {
    const rows = genreTable.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) {
        const cell = rows[i].getElementsByTagName('td')[0];
        if (cell && cell.textContent.trim() === genreId.toString()) {
            rows[i].remove();
            break;
        }
    }
}

function AddGenreRow(genreId, genreName) {
    let tr = genreTable.insertRow();
    let td = tr.insertCell();
    td.textContent = genreId;
    td = tr.insertCell();
    td.textContent = genreName;

    td = tr.insertCell();
    let deleteBtnDiv = document.createElement('div');
    deleteBtnDiv.classList.add('link', 'underline-visible')
    deleteBtnDiv.textContent = "Delete"
    deleteBtnDiv.dataset.id = genreId;
    deleteBtnDiv.addEventListener('click', GenreDeleteBtnClickHandler);
    td.appendChild(deleteBtnDiv);
}

function GetFilmId() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get('id');
}