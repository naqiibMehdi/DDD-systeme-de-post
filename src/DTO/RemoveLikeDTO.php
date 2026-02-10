<?php

namespace App\DTO;

final readonly class RemoveLikeDTo
{

    public function __construct(
        public string $commentId,
        public string $userId,
    ) {}
}
