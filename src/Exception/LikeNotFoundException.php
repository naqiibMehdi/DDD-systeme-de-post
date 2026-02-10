<?php

namespace App\Exception;

class LikeNotFoundException extends \Exception {

public static function forUser(string $userId): self
    {
        return new self("L'utilisateur $userId n'a pas liké ce commentaire");
    }
}