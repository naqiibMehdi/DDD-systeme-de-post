<?php

namespace App\DTO;

final readonly class CreatePostDTO
{

    public function __construct(
        public string $authorId,
        public string $title,
        public string $content,
    ) {}
}
