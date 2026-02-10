<?php

namespace App\DTO;

final readonly class AddCommentDTO
{

    public function __construct(
        public string $postId,
        public string $authorId,
        public string $content,
    ) {}
}
