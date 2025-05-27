const review = {
    ReviewID: 29,
    FilmID: 14,
    Title: "The Matrix",
    Poster: "matrix.jpg",
    ReleaseDate: "1999-03-31",
    UserID: 2,
    Rating: 5,
    ReviewText: "nuh....",
    ReviewDate: "2025-05-21 13:39:05",
    LikesCount: 0,
    IsLikedByCurrentUser: false
};

let reviewsDiv = document.querySelector('#user-reviews');
reviewsDiv.append(CreateReviewComponent(review));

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

    headerDiv.append(titleDiv, releaseDiv);
    contentDiv.append(headerDiv, ratingDiv, reviewTextDiv, reviewDateDiv);
    reviewDiv.append(posterImg, contentDiv);

    return reviewDiv;
}

function GetYearFromDate(dateString) {
    const date = new Date(dateString);
    return date.getFullYear();
}