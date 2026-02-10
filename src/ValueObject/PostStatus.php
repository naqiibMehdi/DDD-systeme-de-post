<?php

namespace App\ValueObject;

final readonly class PostStatus
{

    private const string DRAFT = "draft";
    private const string PUBLISHED = "published";
    private const string ARCHIVED = "archived";

    public function __construct(private string $status) {}

    public static function draft(): self
    {
        return new self(self::DRAFT);
    }

    public static function published(): self
    {
        return new self(self::PUBLISHED);
    }

    public static function archived(): self
    {
        return new self(self::ARCHIVED);
    }

    public function isDraft(): bool
    {
        return $this->status === self::DRAFT;
    }

    public function isPublished(): bool
    {
        return $this->status === self::PUBLISHED;
    }

    public function isArchived(): bool
    {
        return $this->status === self::ARCHIVED;
    }

    public function equals(PostStatus $postStatus): bool
    {
        return $this->status === $postStatus->getValue();
    }

    public function getValue(): string
    {
        return $this->status;
    }
}
