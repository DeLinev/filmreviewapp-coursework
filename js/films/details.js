LoadReviews();

let titles = document.querySelectorAll('.tab-title');
let tabs = document.querySelectorAll('.tab');

let activeTab = 0;
for (let i = 0; i < titles.length; i++) {
    titles[i].addEventListener('click', (e) => {
        console.log(titles[i]);
        titles[activeTab].classList.remove('active-tab-title');
        tabs[activeTab].classList.remove('active-tab');
        titles[i].classList.add('active-tab-title');
        tabs[i].classList.add('active-tab')
        activeTab = i;
        console.log(activeTab);
    })

}

function LoadReviews() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);

    const filmId = urlParams.get('id');

    fetch(`http://coursework/films/getReviews?filmId=${filmId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => SetReviews(data));
}

function SetReviews(reviews) {
    let reviewsContainer = document.querySelector('.reviews');
    for (let review of reviews) {
        let reviewElement = createReviewElement(review);
        let likesElement = reviewElement.querySelector('.likes')
        likesElement.addEventListener('click', (e) => {
            let likesCountDiv = likesElement.querySelector('.likes-count');
            let likesCount = parseInt(likesCountDiv.innerHTML);

            if (likesElement.classList.contains('active')) {
                likesCount--;
            } else {
                likesCount++;
            }

            likesCountDiv.innerText = ` ${likesCount}`;
            likesElement.classList.toggle('active');
        })
        reviewsContainer.appendChild(reviewElement);
    }
}

function createReviewElement(review) {
    let reviewDiv = document.createElement('div');
    reviewDiv.classList.add('review');

    const usersDir = "/images/user_avatars/";
    let avatarPath, alt;

    if (review.ProfilePicture) {
        avatarPath = usersDir + review.ProfilePicture;
        alt = `${review.UserId} avatar`;
    } else {
        avatarPath = "../../images/user_avatars/users_avatar_placeholder.png";
        alt = `${review.UserId} avatar`;
    }

    const img = document.createElement("img");
    img.classList.add("avatar");
    img.src = avatarPath;
    img.alt = alt;

    const reviewContent = document.createElement('div');
    reviewContent.classList.add('review-content');

    const reviewHeader = document.createElement('div');
    reviewHeader.classList.add('review-header');

    const username = document.createElement('div');
    username.classList.add('username');
    username.innerText = review.Username;

    const rating = document.createElement('div');
    rating.classList.add('rating')
    rating.innerText = review.Rating;

    let div = document.createElement('div');
    let reviewTextDiv = document.createElement('div');
    reviewTextDiv.innerText = review.ReviewText;

    let date = document.createElement('div');
    date.classList.add('date');

    let dateIcon = document.createElement('i');
    dateIcon.classList.add('fa-solid', 'fa-calendar-days')

    let likesDivElement = document.createElement('div');
    likesDivElement.classList.add('likes');

    let likesIcon = document.createElement('i');
    likesIcon.classList.add('fa-solid', 'fa-heart');

    let likesCountDiv = document.createElement('div');
    likesCountDiv.classList.add('likes-count');
    likesCountDiv.innerText = review.LikesCount;

    reviewHeader.append(username, rating);

    likesDivElement.append(likesIcon, likesCountDiv);
    date.append(dateIcon, ' ' + review.ReviewDate);
    div.append(reviewTextDiv, date);
    reviewContent.append(reviewHeader, div, likesDivElement);

    reviewDiv.append(img, reviewContent);

    return reviewDiv;
}