<?php
namespace App\Core;

/** Petit objet utilisateur attendu par views/layout_admin.php du projet commun ($user->getUsername()) */
class PgUser
{
    private string $username;

    public function __construct(string $username)
    {
        $this->username = $username;
    }

    public function getUsername(): string
    {
        return $this->username;
    }
}
