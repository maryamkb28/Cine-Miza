
<?php
class Movie {
    public $id;
    public $title;
    public $overview;
    public $poster_path;
    public $release_date;
    public $vote_average;
    public $genres;
    public $youtube_key;
    public $watch_link;
    public $watch_providers;

    public function __construct($data = []) {
        $this->id = $data['id'] ?? null;
        $this->title = $data['title'] ?? '';
        $this->overview = $data['overview'] ?? '';
        $this->poster_path = $data['poster_path'] ?? '';
        $this->release_date = $data['release_date'] ?? null;
        $this->vote_average = $data['vote_average'] ?? 0;
        $this->genres = $data['genres'] ?? '';

        $this->youtube_key = $data['youtube_key'] ?? null;
        $this->watch_link = $data['watch_link'] ?? null;

        $providers = $data['watch_providers'] ?? '[]';

        $this->watch_providers = is_array($providers)
            ? $providers
            : (json_decode($providers, true) ?? []);
    }
}
