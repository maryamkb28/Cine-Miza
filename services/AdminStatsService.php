<?php
class AdminStatsService
{
    public function getDashboard(): array
    {
        $users     = new UserDAO();
        $movies    = new MovieDAO();
        $favorites = new FavoriteDAO();

        $totalUsers     = $users->countAll();
        $totalFavorites = $favorites->countAll();
        $topGenres      = $users->topPreferenceGenres(5);

        return [
            'totalUsers'     => $totalUsers,
            'totalMovies'    => $movies->countAll(),
            'totalFavorites' => $totalFavorites,
            'newUsersWeek'   => $users->countSince(7),
            'avgFavorites'   => $totalUsers ? round($totalFavorites / $totalUsers, 1) : 0,
            'recentUsers'    => $users->latest(5),
            'topMovies'      => $favorites->topMovies(5),
            'topGenres'      => $topGenres,
            'maxGenre'       => $topGenres ? max(array_column($topGenres, 'nb')) : 1,
        ];
    }
}