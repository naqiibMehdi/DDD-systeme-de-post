<?php

namespace App\Entity;

use App\DTO\AddCommentDTO;
use App\DTO\CreatePostDTO;
use App\ValueObject\CommentContent;
use App\ValueObject\CommentId;
use App\ValueObject\Likes;
use App\ValueObject\PostId;
use App\ValueObject\PostStatus;
use App\ValueObject\UserId;
use DateTimeImmutable;

class Comment
{

    public function __construct(
        private CommentId $commentId,
        private PostId $postId,
        private UserId $userId,
        private CommentContent $content,
        private Likes $likes,
        private DateTimeImmutable $createdAt = new DateTimeImmutable()
    ) {}

    public static function create(PostId $postId, UserId $userId, CommentContent $comment): self
    {

        return new self(new CommentId(uniqid("comment_")), $postId, $userId, $comment, Likes::empty());
    }

    public function id(): CommentId
    {
        return $this->commentId;
    }

    public function authorId(): UserId
    {
        return $this->userId;
    }
    public function postId(): PostId
    {
        return $this->postId;
    }

    public function content(): CommentContent
    {
        return $this->content;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function likesCount(): int
    {
        return $this->likes->count();
    }

    public function addLike(UserId $userId): void
    {
       $like = Like::create($this->commentId, $userId);

       $this->likes = $this->likes->add($like);
    }

    public function hasLikedBy(UserId $userId): bool
    {
        return $this->likes->hasLikedBy($userId);
    }

    public function removeLike(UserId $userId): void
    {
        $this->likes = $this->likes->remove($userId);
    }
}
