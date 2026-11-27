<?php
class UserService
{
    private UserDAO $users;

    public function __construct()
    {
        $this->users = new UserDAO();
    }

    /** @return array{ok: bool, message: string} */
    public function delete(int $id, int $currentAdminId): array
    {
        if ($id <= 0) {
            return ['ok' => false, 'message' => 'Utilisateur invalide.'];
        }
        if ($id === $currentAdminId) {
            return ['ok' => false, 'message' => 'Tu ne peux pas supprimer ton propre compte.'];
        }
        if (!$this->users->deleteWithRelations($id)) {
            return ['ok' => false, 'message' => 'Suppression impossible (administrateur ou utilisateur introuvable).'];
        }
        return ['ok' => true, 'message' => 'Utilisateur supprimé.'];
    }
}