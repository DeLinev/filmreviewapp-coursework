FetchUserReviews();

function FetchUserReviews() {
    fetch(`http://coursework/users/getUserReviews?userId=${GetUserId()}`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(response => response.json())
        .then(data => RenderUserReviews(data.userReviews))
        .catch(error => console.error('Fetch error:', error));
}

function RenderUserReviews(reviews) {
    let reviewsDiv = document.querySelector('#user-reviews');
    if (reviews.length === 0) {
        let infoDiv = document.createElement('div');
        infoDiv.classList.add('user-info');
        infoDiv.textContent = "This user has not left any reviews"
        reviewsDiv.appendChild(infoDiv);
    }
    for (let review of reviews) {
        reviewsDiv.appendChild(CreateReviewComponent(review))
    }
}

function CreateReviewComponent(review) {
    let reviewDiv = document.createElement('div');
    reviewDiv.classList.add('review-container');

    let posterImg = document.createElement('img');
    posterImg.classList.add('poster');
    posterImg.src = "../../images/film_posters/" + review.Poster;

    let contentDiv = document.createElement('div');
    contentDiv.classList.add('review-content');

    let headerDiv = document.createElement('div');

    let titleDiv = document.createElement('a');
    titleDiv.classList.add('title', 'link')
    titleDiv.textContent = review.Title + " ";
    titleDiv.href = `/films/details?id=${review.FilmID}`;

    let releaseYear = GetYearFromDate(review.ReleaseDate);
    let releaseDiv = document.createElement('span');
    releaseDiv.classList.add('year');
    releaseDiv.textContent = releaseYear.toString();

    let ratingDiv = document.createElement('div');
    ratingDiv.classList.add('rating');
    ratingDiv.textContent = review.Rating.toString();

    let reviewTextDiv = document.createElement('div');
    reviewTextDiv.classList.add('review-text');
    reviewTextDiv.textContent = review.ReviewText;

    let reviewDateDiv = document.createElement('div');
    reviewDateDiv.classList.add('review-date');
    reviewDateDiv.innerHTML = `<i class="fa-solid fa-calendar-days"></i> ${review.ReviewDate}`

    let likesDiv = CreateLikeContainer(review);

    headerDiv.append(titleDiv, releaseDiv);
    contentDiv.append(headerDiv, ratingDiv, reviewTextDiv, reviewDateDiv, likesDiv);
    reviewDiv.append(posterImg, contentDiv);

    return reviewDiv;
}

function GetYearFromDate(dateString) {
    const date = new Date(dateString);
    return date.getFullYear();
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

function GetUserId() {
    const queryString = window.location.search;
    const urlParams = new URLSearchParams(queryString);
    return urlParams.get('id');
}