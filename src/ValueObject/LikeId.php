<?php

namespace App\ValueObject;

use InvalidArgumentException;

final readonly class LikeId {

    public function __construct(private string $likeId)
    {
        if(empty($this->likeId)){
            throw new InvalidArgumentException("l'id ne peut être vide");
        }
    }

    public function value(): string
    { 
        return $this->likeId;
    }

    public function equals(LikeId $likeId): bool
    {
        return $this->value() === $likeId->value();
    }
}