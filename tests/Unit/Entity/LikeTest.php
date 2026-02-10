<?php

namespace Tests\Unit\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Like;
use App\ValueObject\CommentId;
use App\ValueObject\UserId;

class LikeTest extends TestCase
{
    public function test_can_create_like(): void
    {
        $commentId = new CommentId('comment-123');
        $userId = new UserId('user-456');
        
        $like = Like::create($commentId, $userId);
        
        $this->assertInstanceOf(Like::class, $like);
        $this->assertTrue($like->commentId()->equals($commentId));
        $this->assertTrue($like->userId()->equals($userId));
    }
    
    public function test_like_has_creation_date(): void
    {
        $like = Like::create(
            new CommentId('comment-123'),
            new UserId('user-456')
        );
        
        $this->assertInstanceOf(\DateTimeImmutable::class, $like->createdAt());
    }
    
    public function test_like_has_unique_id(): void
    {
        $like1 = Like::create(
            new CommentId('comment-123'),
            new UserId('user-456')
        );
        
        $like2 = Like::create(
            new CommentId('comment-123'),
            new UserId('user-456')
        );
        
        $this->assertFalse($like1->id()->equals($like2->id()));
    }
}