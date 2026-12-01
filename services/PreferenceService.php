<?php
class PreferenceService
{
    private const ALLOWED = [
        'Action', 'Aventure', 'Animation', 'Comédie', 'Crime', 'Documentaire',
        'Drame', 'Familial', 'Fantastique', 'Histoire', 'Horreur', 'Musique',
        'Mystère', 'Romance', 'Science-Fiction', 'Téléfilm', 'Thriller',
        'Guerre', 'Western'
    ];

    private PreferenceDAO $dao;

    public function __construct()
    {
        $this->dao = new PreferenceDAO();
    }

    public function getGenres(int $userId): array
    {
        return $this->dao->getGenres($userId);
    }

    /** @return bool true si enregistré, false si aucun genre valide */
    public function save(int $userId, array $genres): bool
    {
        // On garde uniquement les genres connus, sans doublons
        $clean = array_values(array_unique(array_intersect($genres, self::ALLOWED)));

        if (empty($clean)) {
            return false;
        }
        $this->dao->replaceGenres($userId, $clean);
        return true;
    }
}