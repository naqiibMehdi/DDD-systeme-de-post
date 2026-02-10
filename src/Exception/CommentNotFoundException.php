<?php

namespace App\Exception;

class CommentNotFoundException extends \Exception {

public static function withId(string $id): self
    {
        return new self("Commentaire avec l'ID $id non trouvé");
    }
}