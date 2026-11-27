<?php
class MovieService
{
    public const GENRES = [
        'Action', 'Aventure', 'Animation', 'Comédie', 'Crime', 'Documentaire',
        'Drame', 'Familial', 'Fantastique', 'Histoire', 'Horreur', 'Musique',
        'Mystère', 'Romance', 'Science-Fiction', 'Téléfilm', 'Thriller',
        'Guerre', 'Western',
    ];

    private MovieDAO $movies;

    public function __construct()
    {
        $this->movies = new MovieDAO();
    }

    /**
     * Valide et ajoute un film.
     * @return array{ok: bool, errors: string[], old: array, title: string}
     */
    public function add(array $input): array
    {
        $title  = trim((string)($input['title'] ?? ''));
        $rating = str_replace(',', '.', trim((string)($input['vote_average'] ?? '0')));
        $poster = trim((string)($input['poster_path'] ?? ''));
        $posted = array_filter((array)($input['genres'] ?? []), 'is_string');
        $genres = array_values(array_intersect(self::GENRES, $posted));

        $old = [
            'title' => $title, 'vote_average' => $rating,
            'poster_path' => $poster, 'genres' => $genres,
        ];

        $errors = [];
        if ($title === '' || mb_strlen($title) > 255) {
            $errors[] = 'Le titre est obligatoire (255 caractères max).';
        }
        if (!is_numeric($rating) || $rating < 0 || $rating > 10) {
            $errors[] = 'La note doit être comprise entre 0 et 10.';
        }
        if ($poster !== '' && !preg_match('#^/[A-Za-z0-9._-]+\.(jpg|jpeg|png|webp)$#i', $poster)) {
            $errors[] = "Le chemin de l'affiche est invalide (ex : /abc123.jpg).";
        }
        if (!$genres) {
            $errors[] = 'Choisis au moins un genre.';
        }
        if (!$errors && $this->movies->existsByTitle($title)) {
            $errors[] = 'Un film avec ce titre existe déjà.';
        }

        if (!$errors) {
            try {
                $this->movies->create(
                    $this->movies->nextId(),
                    $title,
                    $poster !== '' ? $poster : null,
                    (float) $rating,
                    implode(', ', $genres)
                );
            } catch (Throwable $e) {
                error_log('MovieService::add ' . $e->getMessage());
                $errors[] = "Erreur lors de l'ajout du film.";
            }
        }

        return ['ok' => !$errors, 'errors' => $errors, 'old' => $old, 'title' => $title];
    }

    public function delete(int $id): bool
    {
        return $id > 0 && $this->movies->deleteWithFavorites($id);
    }
}