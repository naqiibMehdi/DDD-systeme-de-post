<?php

namespace App\Repository;

use App\Entity\Comment;
use App\ValueObject\CommentId;

interface CommentRepositoryInterface {
    public function save(Comment $comment): void;
    public function findById(CommentId $commentId): ?Comment;
    public function delete(CommentId $comment): void;
}