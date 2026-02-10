<?php

namespace App\Entity;

use App\ValueObject\CommentId;
use App\ValueObject\LikeId;
use App\ValueObject\UserId;
use DateTimeImmutable;

class Like {

    public function __construct(
        private LikeId $likeId,
        private CommentId $commentId,
        private UserId $userId,
        private DateTimeImmutable $createdAt = new DateTimeImmutable()
    ){}

    public static function create(CommentId $commentId, UserId $userId): self
    {
        return new self(new LikeId(uniqid("like_")), $commentId, $userId);
    }

    public function id(): LikeId
    {
        return $this->likeId;
    }

    public function userId(): UserId
    {
        return $this->userId;
    }

    public function commentId(): CommentId
    {
        return $this->commentId;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }
}