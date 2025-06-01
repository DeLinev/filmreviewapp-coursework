// genre management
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

// crew member management
const addCrewmemButton = document.querySelector('#add-crewmem-btn');
const crewmemInput = document.querySelector('#crewmem-input');
const crewmemDatalistOptions = document.querySelectorAll('#crewmems-list option');
const rolesSelect = document.querySelector('#roles-select');
const crewmemTable = document.querySelector('#crewmem-table');
const crewmemErrorSpan = document.querySelector('#crew-error');
const crewmemDeleteButtons = document.querySelectorAll('.delete-crewmem-button');

addCrewmemButton.addEventListener('click', () => {
    let crewmemFullname = crewmemInput.value;
    let selectedPersonID = null;
    let roleId = parseInt(rolesSelect.value);
    let roleName = rolesSelect.options[rolesSelect.selectedIndex].textContent;
    let filmId = parseInt(GetFilmId());

    crewmemDatalistOptions.forEach(option => {
        if (option.value === crewmemFullname) {
            selectedPersonID = option.textContent;
        }

    });

    if (!selectedPersonID) {
        crewmemErrorSpan.textContent = "PersonID doesnt exist for this name";
        crewmemErrorSpan.classList.remove('flash-success');
        void crewmemErrorSpan.offsetWidth;
        crewmemErrorSpan.classList.add('flash-success');
    }

    fetch('http://coursework/admin/addCrewmemToFilm', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            filmId,
            personId: parseInt(selectedPersonID),
            roleId
        })
    })
        .then(response => response.json())
        .then(data => HandleAddCrewmem(data, selectedPersonID, crewmemFullname, roleName, roleId))
        .catch(error => console.error('Fetch error:', error));
});

function HandleAddCrewmem(data, peronId, fullname, roleName, roleId) {
    console.log(data);
    crewmemErrorSpan.textContent = '';
    if (data.isSuccess) {
        AddCrewmemRow(peronId, fullname, roleName, roleId);
    } else {
        crewmemErrorSpan.textContent = 'Error occurred. Most likely this person with this role already exists';
        crewmemErrorSpan.classList.remove('flash-success');
        void crewmemErrorSpan.offsetWidth;
        crewmemErrorSpan.classList.add('flash-success');
    }
}

for (let deleteBtn of crewmemDeleteButtons) {
    deleteBtn.addEventListener('click', CrewmemDeleteBtnClickHandler)
}

function AddCrewmemRow(peronId, fullname, roleName, roleId) {
    let tr = crewmemTable.insertRow();
    let td = tr.insertCell();
    td.textContent = peronId;
    td = tr.insertCell();
    td.textContent = fullname;
    td = tr.insertCell();
    td.textContent = roleName;

    td = tr.insertCell();
    let deleteBtnDiv = document.createElement('div');
    deleteBtnDiv.classList.add('link', 'underline-visible', 'delete-crewmem-button')
    deleteBtnDiv.textContent = "Delete";
    deleteBtnDiv.dataset.personId = peronId;
    deleteBtnDiv.dataset.roleId = roleId;
    deleteBtnDiv.addEventListener('click', CrewmemDeleteBtnClickHandler);
    td.appendChild(deleteBtnDiv);
}

function CrewmemDeleteBtnClickHandler() {
    let filmId = parseInt(GetFilmId());
    let personId = parseInt(this.dataset.personId);
    let roleId = parseInt(this.dataset.roleId);

    fetch(`http://coursework/admin/removeCrewmemFromFilm`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            filmId,
            personId,
            roleId
        })
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error('Fetch error:', error));

    DeleteRowByPersonId(personId, roleId);
}

function DeleteRowByPersonId(personId, roleId) {
    console.log(personId, roleId);
    const rows = crewmemTable.getElementsByTagName('tr');

    for (let i = 1; i < rows.length; i++) { // skip header row
        const cells = rows[i].getElementsByTagName('td');
        if (cells.length >= 3) {
            const rowPersonId = cells[0].textContent.trim();
            let currentRowDeleteBtn = rows[i].querySelector('.delete-crewmem-button');
            const rowRoleId = currentRowDeleteBtn?.getAttribute('data-role-id');
            console.log('row data:', rowPersonId, rowRoleId);
            if (rowPersonId === personId.toString() && rowRoleId === roleId.toString()) {
                rows[i].remove();
                break;
            }
        }
    }
}

function GetFilmId() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get('id');
}