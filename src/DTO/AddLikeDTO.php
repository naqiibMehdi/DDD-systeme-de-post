<?php

namespace App\DTO;

final readonly class AddLikeDTO
{

    public function __construct(
        public string $commentId,
        public string $userId,
    ) {}
}
