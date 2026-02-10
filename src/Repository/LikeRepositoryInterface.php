<?php

namespace App\Repository;

use App\Entity\Like;
use App\ValueObject\CommentId;
use App\ValueObject\LikeId;
use App\ValueObject\UserId;

interface LikeRepositoryInterface {
    public function save(Like $like): void;
    public function findByCommentAndUser(CommentId $commentId, UserId $userId): ?Like;
    public function delete(LikeId $likeId): void;
}