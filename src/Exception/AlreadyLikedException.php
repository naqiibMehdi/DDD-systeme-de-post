<?php

namespace App\Exception;

class AlreadyLikedException extends \Exception {

public static function forUser(string $userId): self
    {
        return new self("L'utilisateur $userId a déjà liké ce commentaire");
    }
}