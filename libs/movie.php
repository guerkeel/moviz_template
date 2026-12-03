<?php
    function getMovies() {
        $tableau = [
            ["title" =>"The Dark Knight", "img" => "https://placehold.co/600x400?text=The+Dark+Knight", "summary" =>"The Dark Knight (2008), réalisé par Christopher Nolan, est le deuxième film de la trilogie Batman de Nolan. Il suit Batman alors qu'il affronte le Joker, un criminel anarchiste qui cherche à semer le chaos à Gotham City.", "release_date" =>"2008"],
            ["title" =>"Inception", "img" => "https://placehold.co/600x400?text=Inception", "summary" =>"Inception (2010), réalisé par Christopher Nolan, suit Dominic « Dom » Cobb, un voleur capable de s'infiltrer dans les rêves pour dérober des secrets, qui doit accomplir l'inverse — implanter une idée dans l'esprit d'un héritier — pour pouvoir rentrer auprès de ses enfants.", "release_date" =>"2010"],
            ["title" =>"Interstellar", "img" => "https://placehold.co/600x400?text=Interstellar", "summary" =>"Interstellar (2014), réalisé par Christopher Nolan, suit Cooper, un ancien pilote de la NASA devenu agriculteur, qui part à travers un trou de ver pour trouver une nouvelle planète habitable alors que la Terre meurt de tempêtes de poussière et de famines.", "release_date" =>"2014"],
            ["title" =>"Tenet", "img" => "https://placehold.co/600x400?text=Tenet", "summary" =>"Tenet est un film d'espionnage et de science-fiction réalisé par Christopher Nolan (2020), dans lequel un agent secret utilise l'inversion temporelle pour empêcher une catastrophe mondiale.", "release_date" =>"2020"],
            ["title" =>"Oppenheimer", "img" => "https://placehold.co/600x400?text=Oppenheimer", "summary" =>"Oppenheimer est un biopic historique de trois heures (180 minutes) écrit et réalisé par Christopher Nolan, sorti en juillet 2023. Il retrace le parcours du physicien J. Robert Oppenheimer, directeur du projet Manhattan ayant mené à la création de la bombe atomique, ainsi que son audition de sécurité en 1954 face aux tensions de la guerre froide.", "release_date" =>"2023"],
            ["title" =>"L'Odyssée", "img" => "https://placehold.co/600x400?text=L'Odysée", "summary" =>"L'Odyssée est un péplum mythologique de 2 heures 52 minutes écrit, réalisé et coproduit par Christopher Nolan, sorti en salles le 15 juillet 2026 en France (le 17 juillet en Amérique du Nord) et distribué par Universal Pictures. Adaptation libre de l'épopée d'Homère, le film suit le retour périlleux d'Ulysse vers Ithaque après la guerre de Troie.", "release_date" =>"2026"]
        ];
        return $tableau;
    }

    function getMovieByIndex($index) {
        return getMovies()[$index];
    }
?>