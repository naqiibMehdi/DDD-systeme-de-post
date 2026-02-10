<?php

namespace App\ValueObject;

use InvalidArgumentException;

final readonly class CommentId
{

    public function __construct(private string $commentId) 
    {
        if(empty($this->commentId)){
            throw new InvalidArgumentException("L'id du commentaire ne peut être vide");
        }
    }

    public function value(): string
    {
        return $this->commentId;
    }

    public function equals(CommentId $commentId): bool
    {
        return $this->value() === $commentId->value();
    }
}
