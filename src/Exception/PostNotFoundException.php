<?php
namespace App\Exception;

class PostNotFoundException extends \Exception {

    public static function withId(string $id): self
    {
        return new self("Post avec l'id {$id} non trouvé");
    }
}