FetchUsers();

let usersDiv = document.querySelector('#users');

function FetchUsers(username = null) {
    const params = new URLSearchParams();
    if (username) {
        params.append('username', username)
    }

    fetch(`http://coursework/users/getUsers?${params.toString()}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => RenderUsers(data.users));
}

function RenderUsers(users) {
    for (let user of users) {
        let component = CreateUserComponent(user);
        usersDiv.appendChild(component);
    }
}

function CreateUserComponent(user) {
    let userDiv = document.createElement('div');
    userDiv.classList.add('user');

    let avatarImg = document.createElement('img');
    avatarImg.classList.add('avatar');
    if (user.ProfilePicture) {
        avatarImg.src = "../../images/user_avatars/" + user.ProfilePicture;
    }
    else {
        avatarImg.src = "../../images/user_avatars/users_avatar_placeholder.png";
    }

    let usernameDiv = document.createElement('a');
    usernameDiv.classList.add('username');
    usernameDiv.textContent = user.Username;
    usernameDiv.href = `/users/details?id=${user.UserId}`;

    userDiv.append(avatarImg, usernameDiv);

    return userDiv;
}

let searchForm = document.querySelector('.search-username-form');

searchForm.addEventListener('submit', (e) => {
    e.preventDefault();
    let usernameInput = document.querySelector('#username');

    usersDiv.innerHTML = "";
    FetchUsers(usernameInput.value);
})