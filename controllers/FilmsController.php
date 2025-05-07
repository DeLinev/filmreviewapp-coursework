<?php
namespace controllers;

use classes\Controller;
use classes\Core;
use models\Film;

class FilmsController extends Controller {
    public function indexAction() {
        $db = Core::getInstance()->DbContext;

        $film = new Film();
        $film->FilmID = 11;
        $film->Title = 'The Matrix';
        $film->ReleaseDate = '1999-03-31';
        $film->Runtime = 136;
        $film->Plot = 'A computer hacker learns about the true nature of reality and his role in the war against its controllers.';
        $film->Poster = 'matrix.jpg';
        $film->AverageRating = 0;
        $film->TotalRatings = 0;
        $film->AddedDate = date('Y-m-d H:i:s');
//        $film->save();

        return $this->view();
    }
}