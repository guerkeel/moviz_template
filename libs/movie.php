<?php
    function getMovies() {
        $tableau = [
            ["title" =>"Interstellar", "summary" =>"Interstellar (2014), réalisé par Christopher Nolan, suit Cooper, un ancien pilote de la NASA devenu agriculteur, qui part à travers un trou de ver pour trouver une nouvelle planète habitable alors que la Terre meurt de tempêtes de poussière et de famines.", "release_date" =>"2014"],
            ["title" =>"Inception", "summary" =>"Inception (2010), réalisé par Christopher Nolan, suit Dominic « Dom » Cobb, un voleur capable de s'infiltrer dans les rêves pour dérober des secrets, qui doit accomplir l'inverse — implanter une idée dans l'esprit d'un héritier — pour pouvoir rentrer auprès de ses enfants.", "release_date" =>"2010"],
            ["title" =>"Tenet", "summary" =>"Tenet est un film d'espionnage et de science-fiction réalisé par Christopher Nolan (2020), dans lequel un agent secret utilise l'inversion temporelle pour empêcher une catastrophe mondiale.", "release_date" =>"2020"]
        ];
        return $tableau;
    }

    function getMovieByIndex($index) {
        return getMovies()[$index];
    }
?>