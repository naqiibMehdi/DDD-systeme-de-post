<?php

namespace App\Entity;

use App\DTO\CreatePostDTO;
use App\ValueObject\PostId;
use App\ValueObject\PostStatus;
use App\ValueObject\UserId;
use DateTimeImmutable;

class Post {

    public function __construct(
        private PostId $postId,
        private UserId $userId,
        private string $title,
        private string $content,
        private PostStatus $status,
        private DateTimeImmutable $createdAt = new DateTimeImmutable()
    ){}

    public static function create(CreatePostDTO $dto): self
    {
        $userId = new UserId($dto->authorId);
        $title = $dto->title;
        $content = $dto->content;

        return new self(new PostId(uniqid("post_")), $userId, $title, $content, PostStatus::draft());
    }

    public function id(): PostId
    {
        return $this->postId;
    }

    public function authorId(): UserId
    {
        return $this->userId;
    }

    public function title(): string
    {
        return $this->title;
    }


    public function content(): string
    {
        return $this->content;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function publish(): void
    {
        $this->status = PostStatus::published();
    }

    public function archive(): void
    {
        $this->status = PostStatus::archived();
    }

    public function canReceiveComments(): bool
    {
        if($this->status()->isPublished()){
            return true;
        }

        return false;
    }

    public function status(): PostStatus
    {
        return $this->status;
    }

}