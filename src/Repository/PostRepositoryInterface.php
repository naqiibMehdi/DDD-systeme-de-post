<?php

namespace App\Repository;

use App\Entity\Post;
use App\ValueObject\PostId;

interface PostRepositoryInterface {
    public function save(Post $post): void;
    public function findById(PostId $postId): ?Post;
    public function delete(PostId $postId): void;
}