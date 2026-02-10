<?php

namespace App\ValueObject;

use InvalidArgumentException;

final readonly class CommentContent
{
    private const int MIN_LENGTH = 10;
    private const int MAX_LENGTH = 500;

    public function __construct(private string $comment) 
    {
        if(empty($this->comment)){
            throw new InvalidArgumentException("Le commentaire ne peut pas être vide");
        }

        if(iconv_strlen($this->comment) < self::MIN_LENGTH){
            throw new InvalidArgumentException("Le commentaire doit contenir au moins 10 caractères");
        }

        if(iconv_strlen($this->comment) > self::MAX_LENGTH){
            throw new InvalidArgumentException("Le commentaire ne doit pas dépasser 500 caractères");
        }
    }

    public function value(): string
    {
        return $this->comment;
    }
}
