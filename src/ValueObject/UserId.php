<?php

namespace App\ValueObject;

final class UserId
{

    public function __construct(private string $userId) 
    {
        $this->userId = $this->userId ?? uniqid("user_");
    }

    public function value(): string
    {
        return $this->userId;
    }

    public function equals(UserId $userId): bool
    {
        return $this->value() === $userId->value();
    }
}
