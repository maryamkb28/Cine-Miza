<?php
class Movie {
    public $id, $title, $overview, $poster_path, $release_date, $vote_average, $genres;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->title = $data['title'] ?? '';
        $this->overview = $data['overview'] ?? '';
        $this->poster_path = $data['poster_path'] ?? '';
        $this->release_date = $data['release_date'] ?? null;
        $this->vote_average = $data['vote_average'] ?? 0;
        $this->genres = $data['genres'] ?? '';
    }
}