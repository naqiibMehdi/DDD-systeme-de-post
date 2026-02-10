<?php

namespace Tests\Unit\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Comment;
use App\ValueObject\PostId;
use App\ValueObject\UserId;
use App\ValueObject\CommentContent;
use App\Exception\AlreadyLikedException;
use App\Exception\LikeNotFoundException;

class CommentLikesTest extends TestCase
{
    public function test_new_comment_has_zero_likes(): void
    {
        $comment = $this->createComment();
        
        $this->assertEquals(0, $comment->likesCount());
    }
    
    public function test_can_add_like_to_comment(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-123');
        
        $comment->addLike($userId);
        
        $this->assertEquals(1, $comment->likesCount());
        $this->assertTrue($comment->hasLikedBy($userId));
    }
    
    public function test_cannot_like_comment_twice(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-123');
        
        $comment->addLike($userId);
        
        $this->expectException(AlreadyLikedException::class);
        $this->expectExceptionMessage("L'utilisateur user-123 a déjà liké ce commentaire");
        
        $comment->addLike($userId);
    }
    
    public function test_can_remove_like_from_comment(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-123');
        
        $comment->addLike($userId);
        $this->assertEquals(1, $comment->likesCount());
        
        $comment->removeLike($userId);
        
        $this->assertEquals(0, $comment->likesCount());
        $this->assertFalse($comment->hasLikedBy($userId));
    }
    
    public function test_cannot_remove_non_existent_like(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-999');
        
        $this->expectException(LikeNotFoundException::class);
        $this->expectExceptionMessage("L'utilisateur user-999 n'a pas liké ce commentaire");
        
        $comment->removeLike($userId);
    }
    
    public function test_can_check_if_user_liked(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-123');
        
        $this->assertFalse($comment->hasLikedBy($userId));
        
        $comment->addLike($userId);
        
        $this->assertTrue($comment->hasLikedBy($userId));
    }
    
    public function test_likes_count_increments_correctly(): void
    {
        $comment = $this->createComment();
        
        $this->assertEquals(0, $comment->likesCount());
        
        $comment->addLike(new UserId('user-1'));
        $this->assertEquals(1, $comment->likesCount());
        
        $comment->addLike(new UserId('user-2'));
        $this->assertEquals(2, $comment->likesCount());
        
        $comment->addLike(new UserId('user-3'));
        $this->assertEquals(3, $comment->likesCount());
    }
    
    public function test_multiple_users_can_like_same_comment(): void
    {
        $comment = $this->createComment();
        $user1 = new UserId('user-1');
        $user2 = new UserId('user-2');
        $user3 = new UserId('user-3');
        
        $comment->addLike($user1);
        $comment->addLike($user2);
        $comment->addLike($user3);
        
        $this->assertEquals(3, $comment->likesCount());
        $this->assertTrue($comment->hasLikedBy($user1));
        $this->assertTrue($comment->hasLikedBy($user2));
        $this->assertTrue($comment->hasLikedBy($user3));
    }
    
    public function test_removing_one_like_does_not_affect_others(): void
    {
        $comment = $this->createComment();
        $user1 = new UserId('user-1');
        $user2 = new UserId('user-2');
        $user3 = new UserId('user-3');
        
        $comment->addLike($user1);
        $comment->addLike($user2);
        $comment->addLike($user3);
        
        $comment->removeLike($user2);
        
        $this->assertEquals(2, $comment->likesCount());
        $this->assertTrue($comment->hasLikedBy($user1));
        $this->assertFalse($comment->hasLikedBy($user2));
        $this->assertTrue($comment->hasLikedBy($user3));
    }
    
    // Helper method
    private function createComment(): Comment
    {
        return Comment::create(
            new PostId('post-123'),
            new UserId('author-456'),
            new CommentContent('Ceci est un commentaire de test')
        );
    }
}