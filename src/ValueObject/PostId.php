<?php

namespace App\ValueObject;

use InvalidArgumentException;

final readonly class PostId
{

    public function __construct(private string $postId) 
    {
        if(empty($this->postId)){
            throw new InvalidArgumentException("L'id du post ne peut être vide");
        }
    }

    public function value(): string
    {
        return $this->postId;
    }
}
