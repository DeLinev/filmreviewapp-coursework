/**
 * Shows whether current user has review or not
 * @type {boolean}
 */
let hasReview = false;
/**
 * Current user review
 * @type {Object}
 */
let userReview;
/**
 * Is this film in current's user watchlist
 * @type {boolean}
 */
let isInUsersWatchlist = false;

await LoadReviews();
LoadCurrentUserReview();
CheckUserWatchlist();

let titles = document.querySelectorAll('.tab-title');
let tabs = document.querySelectorAll('.tab');

let activeTab = 0;
for (let i = 0; i < titles.length; i++) {
    titles[i].addEventListener('click', (e) => {
        titles[activeTab].classList.remove('active-tab-title');
        tabs[activeTab].classList.remove('active-tab');
        titles[i].classList.add('active-tab-title');
        tabs[i].classList.add('active-tab')
        activeTab = i;
    })

}

async function LoadReviews() {
    const filmId = GetFilmId();
    try {
        const reviewsResponse = await fetch(`http://coursework/films/getReviews?filmId=${filmId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const reviewsData = await reviewsResponse.json();

        const rolesResponse = await fetch(`http://coursework/users/currentUserRoles`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        const rolesData = await rolesResponse.json();

        SetReviews(reviewsData, rolesData.roles.includes('Admin'))
    } catch (error) {
        console.error('Error fetching reviews:', error);
    }
}

function LoadCurrentUserReview() {
    const filmId = GetFilmId();

    fetch(`http://coursework/films/getCurrentUserReview?filmId=${filmId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => SetCurrentUserReview(data));
}

function CheckUserWatchlist() {
    let filmId = GetFilmId();
    fetch(`http://coursework/films/isInWatchlist?filmId=${filmId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => RenderWatchlistComponent(data.isInWatchlist))
        .catch(error => console.error("Fetch error: ", error));
}

function FetchUserRoles() {
    fetch(`http://coursework/users/currentUserRoles`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error("Fetch error: ", error));
}

function RenderWatchlistComponent(isInWatchList) {
    isInUsersWatchlist = isInWatchList;
    let iconEl = document.querySelector('#add-watchlist-btn i');
    let buttonTextSpan = document.querySelector('#add-watchlist-btn span');

    if (isInWatchList) {
        iconEl.classList.remove('fa-clock');
        iconEl.classList.add('fa-circle-xmark');
        buttonTextSpan.textContent = 'Remove From Watchlist';
    }
    else {
        iconEl.classList.remove('fa-circle-xmark');
        iconEl.classList.add('fa-clock');
        buttonTextSpan.textContent = 'Add To Watchlist';
    }
}

function GetFilmId() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get('id');
}

function SetReviews(reviews, canDelete) {
    console.log(reviews);
    console.log('canDelete: ', canDelete);
    let reviewsContainer = document.querySelector('.reviews');
    for (let review of reviews) {
        let reviewElement = CreateReviewElement(review, canDelete);
        reviewsContainer.appendChild(reviewElement);
    }
}

function SetCurrentUserReview(review) {
    if (review.length === 0)
        return;

    userReview = review;
    let reviewContainer = document.querySelector('#user-review')

    let title = document.createElement('h3');
    title.innerText = 'YOUR REVIEW';
    title.id = "user-review-title";
    let reviewElement = CreateReviewElement(review, true, true);

    reviewContainer.replaceChildren(title, reviewElement);

    UpdateReviewStatus("Edit your review...", true);
    UpdateReviewForm(review.Rating, review.ReviewText, "Update Review");
}

function UpdateReviewStatus(reviewBtnText, hasReviewStatus) {
    let reviewBtnElement = document.querySelector('#review-btn-content');
    reviewBtnElement.innerText = reviewBtnText;
    hasReview = hasReviewStatus;
}

function UpdateReviewForm(rating, ReivewContent, submitBtnContent) {
    chosenRating = rating;
    let reviewTextarea = document.querySelector('.review-text');
    reviewTextarea.value = ReivewContent;
    let submitBtn = document.querySelector('#review-form button');
    submitBtn.innerText = submitBtnContent
    SetActiveStars(chosenRating);
}

function CreateReviewElement(review, setDeleteButton = false, isUsersReview = false) {
    let reviewDiv = document.createElement('div');
    reviewDiv.classList.add('review');
    reviewDiv.dataset.reviewId = review.ReviewID;
    reviewDiv.dataset.isUsersReview = isUsersReview.toString();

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

    const divEl = document.createElement('div');
    divEl.classList.add('row')

    const username = document.createElement('a');
    username.classList.add('username', 'link');
    username.innerText = review.Username;
    username.href = `/users/details?id=${review.UserID}`

    const rating = document.createElement('div');
    rating.classList.add('rating')
    if (review.Rating)
        rating.innerText = review.Rating;
    else
        rating.style.display = 'none';

    const deleteIcon = document.createElement('i');
    deleteIcon.classList.add('fa-solid', 'fa-circle-xmark', 'delete-btn');
    deleteIcon.addEventListener('click', () => SendDeleteReviewRequest(review.ReviewID))

    let div = document.createElement('div');
    let reviewTextDiv = document.createElement('div');
    reviewTextDiv.classList.add('review-content-text');
    reviewTextDiv.innerText = review.ReviewText;

    let date = document.createElement('div');
    date.classList.add('date');

    let dateIcon = document.createElement('i');
    dateIcon.classList.add('fa-solid', 'fa-calendar-days')

    let likesDivElement = CreateLikeContainer(review);

    if (setDeleteButton) {
        divEl.append(username, rating);
        reviewHeader.append(divEl, deleteIcon);
        reviewHeader.classList.add('justify-space-between')
    }
    else
        reviewHeader.append(username, rating)

    date.append(dateIcon, ' ' + review.ReviewDate);
    div.append(reviewTextDiv, date);
    reviewContent.append(reviewHeader, div, likesDivElement);
    reviewDiv.append(img, reviewContent);

    return reviewDiv;
}

function CreateLikeContainer(review) {
    let likesDivElement = document.createElement('div');
    likesDivElement.classList.add('likes');
    if (review.IsLikedByCurrentUser) {
        likesDivElement.classList.add('active');
    }

    likesDivElement.addEventListener('click', (e) => {
        let likesCountDiv = likesDivElement.querySelector('.likes-count');
        let likesCount = parseInt(likesCountDiv.innerHTML);

        if (likesDivElement.classList.contains('active')) {
            likesCount--;
            SendUnlikeRequest(review.ReviewID)
        } else {
            likesCount++;
            SendLikeRequest(review.ReviewID)
        }

        likesCountDiv.innerText = ` ${likesCount}`;
        likesDivElement.classList.toggle('active');
    })

    let likesIcon = document.createElement('i');
    likesIcon.classList.add('fa-solid', 'fa-heart');

    let likesCountDiv = document.createElement('div');
    likesCountDiv.classList.add('likes-count');
    likesCountDiv.innerText = review.LikesCount;

    likesDivElement.append(likesIcon, likesCountDiv);

    return likesDivElement;
}

function SendLikeRequest(reviewId) {
    fetch(`http://coursework/films/likeReview?reviewId=${reviewId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => console.log(data));
}

function SendUnlikeRequest(reviewId) {
    fetch(`http://coursework/films/unlikeReview?reviewId=${reviewId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => console.log(data));
}

function SendDeleteReviewRequest(reviewId) {
    fetch(`http://coursework/films/deleteReview?reviewId=${reviewId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => HandleDeleteReview(data, reviewId));
}

function HandleDeleteReview(data, reviewId) {
    console.log(data);

    if (data.isSuccess) {
        userReview = null;
        chosenRating = 0
        const userReviewDiv = document.querySelector(`div[data-review-id="${reviewId}"]`);
        console.log(userReviewDiv);
        console.log(userReviewDiv.dataset.isUsersReview);
        if (userReviewDiv.dataset.isUsersReview === 'true') {
            UpdateReviewStatus("Write your review...", false);
            UpdateReviewForm(0, '', "Write a Review");
            document.querySelector('#user-review-title')?.remove();
        }
        UpdateRating(data.updatedRating);
        userReviewDiv.remove();
    }
    else {
        console.log("error occurred while trying to delete review");
    }
}

// review modal
let modal = document.querySelector('.modal-overlay');

let openBtn = document.querySelector('#review-btn');
openBtn.addEventListener('click', (e) => {
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
})

let closeBtn = document.querySelector('.close-btn');
closeBtn.addEventListener('click', (e) => {
    modal.style.display = 'none';
    document.body.style.overflow = '';
})

// stars
let starsContainer = document.querySelector('.stars');
let stars = starsContainer.querySelectorAll('.fa-star');
let chosenRating = 0; // chosen film rating by user

starsContainer.addEventListener('mouseover', (e) => {
    if (e.target.classList.contains('fa-star')) {
        let isTargetHit = false;
        for (let star of stars) {
            if (isTargetHit)
                star.classList.remove('active-star');
            else
                star.classList.add('active-star');

            if (star === e.target)
                isTargetHit = true;
        }
    }
})

starsContainer.addEventListener('mouseleave', (e) => {
    SetActiveStars(chosenRating);
})

function SetActiveStars(rating) {
    let isChosenStarHit = false;
    for (let star of stars) {
        if (isChosenStarHit || chosenRating === 0)
            star.classList.remove('active-star');
        else
            star.classList.add('active-star');

        let starValue = parseInt(star.dataset.value);
        if (starValue === rating)
            isChosenStarHit = true;
    }
}

starsContainer.addEventListener('click', (e) => {
    chosenRating = parseInt(e.target.dataset.value);
})

// review form
let form = document.querySelector('#review-form');
form.addEventListener('submit', (e) => {
    e.preventDefault();
    let textarea = form.querySelector('.review-text');

    if (hasReview)
        UpdateReviewRequest(userReview.ReviewID, chosenRating, textarea.value)
    else
        CreateReviewRequest(chosenRating, textarea.value);
})

function CreateReviewRequest(rating, reviewText) {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    const filmId = urlParams.get('id');

    fetch('http://coursework/films/addReview', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            filmId: filmId,
            rating: rating,
            reviewText: reviewText
        })
    })
        .then(response => response.json())
        .then(data => HandleReviewData(data, rating, reviewText))
        .catch(error => console.error('Fetch error:', error));
}

function UpdateReviewRequest(reviewId, rating, reviewText) {
    console.log(`update review ${reviewId} with rating ${rating} and review text ${reviewText}`);
    let filmId = GetFilmId();

    fetch('http://coursework/films/updateReview', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            filmId: filmId,
            reviewId: reviewId,
            rating: rating,
            reviewText: reviewText
        })
    })
        .then(response => response.json())
        .then(data => HandleUpdateReview(data, rating, reviewText))
        .catch(error => console.error('Fetch error:', error));
}

function HandleReviewData(data, rating, reviewText) {
    console.log(data);
    let errorContainer = document.querySelector('.review-error');
    if ('error' in data) {
        errorContainer.innerText = data.error;
    }
    else {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        errorContainer.innerText = '';

        let review = {
            // FilmID: filmId,
            Rating: rating,
            ReviewText: reviewText,
            ReviewDate: GetCurrentFormattedTime(),
            LikesCount: 0,
            ProfilePicture: data.userData.ProfilePicture,
            Username: data.userData.Username,
            UserID: data.userData.UserID,
            ReviewID: data.reviewId,
        }

        AddNewReview(review);
        UpdateRating(data.updatedRating);
    }
}

function HandleUpdateReview(data, rating, reviewText) {
    console.log(data);
    let errorContainer = document.querySelector('.review-error');
    if ('error' in data) {
        errorContainer.innerText = data.error;
    }
    else {
        modal.style.display = 'none';
        document.body.style.overflow = '';
        errorContainer.innerText = '';

        userReview.Rating = rating;
        userReview.ReviewText = reviewText;
        let reviewTextDiv = document.querySelector('#user-review .review-content .review-content-text');
        reviewTextDiv.innerText = reviewText;
        let ratingDiv = document.querySelector('#user-review .review-content .rating');
        ratingDiv.innerText = rating;

        UpdateRating(data.updatedRating);
    }
}

function AddNewReview(review) {
    userReview = review;
    SetCurrentUserReview(review);
}

function GetCurrentFormattedTime() {
    const now = new Date();

    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0'); // Months are 0-based
    const day = String(now.getDate()).padStart(2, '0');

    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');

    return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
}

function UpdateRating(updatedRating) {
    let ratingDiv = document.querySelector('.film-rating');
    ratingDiv.innerText = updatedRating.toFixed(1);
}

// add to watchlist
let watchlistButton = document.querySelector('#add-watchlist-btn');
watchlistButton.addEventListener('click', () => {
    RenderWatchlistComponent(!isInUsersWatchlist);
    let endpoint;
    if (isInUsersWatchlist)
        endpoint = "addToWatchlist"
    else
        endpoint = "removeFromWatchlist"

    console.log(endpoint);
    let filmId = GetFilmId();
    fetch(`http://coursework/films/${endpoint}?filmId=${filmId}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => console.log(data))
        .catch(error => console.error("Fetch error: ", error))
})