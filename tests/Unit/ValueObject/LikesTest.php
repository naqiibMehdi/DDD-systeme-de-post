<?php

namespace Tests\Unit\ValueObject;

use PHPUnit\Framework\TestCase;
use App\ValueObject\Likes;
use App\Entity\Like;
use App\ValueObject\CommentId;
use App\ValueObject\UserId;
use App\Exception\AlreadyLikedException;
use App\Exception\LikeNotFoundException;

class LikesTest extends TestCase
{
    public function test_can_create_empty_collection(): void
    {
        $likes = Likes::empty();
        
        $this->assertEquals(0, $likes->count());
    }
    
    public function test_can_add_like_to_collection(): void
    {
        $likes = Likes::empty();
        $like = $this->createLike('user-123');
        
        $newLikes = $likes->add($like);
        
        $this->assertEquals(0, $likes->count()); // Original inchangé
        $this->assertEquals(1, $newLikes->count()); // Nouvelle instance
    }
    
    public function test_cannot_add_same_user_twice(): void
    {
        $likes = Likes::empty();
        $userId = new UserId('user-123');
        $like1 = $this->createLike('user-123');
        $like2 = $this->createLike('user-123');
        
        $likes = $likes->add($like1);
        
        $this->expectException(AlreadyLikedException::class);
        $this->expectExceptionMessage("L'utilisateur user-123 a déjà liké ce commentaire");
        
        $likes->add($like2);
    }
    
    public function test_can_remove_like_from_collection(): void
    {
        $likes = Likes::empty();
        $userId = new UserId('user-123');
        $like = $this->createLike('user-123');
        
        $likes = $likes->add($like);
        $newLikes = $likes->remove($userId);
        
        $this->assertEquals(1, $likes->count()); // Original inchangé
        $this->assertEquals(0, $newLikes->count()); // Nouvelle instance
    }
    
    public function test_cannot_remove_non_existent_like(): void
    {
        $likes = Likes::empty();
        $userId = new UserId('user-999');
        
        $this->expectException(LikeNotFoundException::class);
        $this->expectExceptionMessage("L'utilisateur user-999 n'a pas liké ce commentaire");
        
        $likes->remove($userId);
    }
    
    public function test_can_check_if_user_liked(): void
    {
        $likes = Likes::empty();
        $userId = new UserId('user-123');
        $like = $this->createLike('user-123');
        
        $this->assertFalse($likes->hasLikedBy($userId));
        
        $likes = $likes->add($like);
        
        $this->assertTrue($likes->hasLikedBy($userId));
    }
    
    public function test_can_count_likes(): void
    {
        $likes = Likes::empty();
        
        $this->assertEquals(0, $likes->count());
        
        $likes = $likes->add($this->createLike('user-1'));
        $this->assertEquals(1, $likes->count());
        
        $likes = $likes->add($this->createLike('user-2'));
        $this->assertEquals(2, $likes->count());
        
        $likes = $likes->add($this->createLike('user-3'));
        $this->assertEquals(3, $likes->count());
    }
    
    public function test_collection_is_immutable(): void
    {
        $likes = Likes::empty();
        $like = $this->createLike('user-123');
        
        $newLikes = $likes->add($like);
        
        $this->assertNotSame($likes, $newLikes);
        $this->assertEquals(0, $likes->count());
        $this->assertEquals(1, $newLikes->count());
    }
    
    public function test_can_create_from_array(): void
    {
        $likesArray = [
            $this->createLike('user-1'),
            $this->createLike('user-2'),
            $this->createLike('user-3'),
        ];
        
        $likes = Likes::fromArray($likesArray);
        
        $this->assertEquals(3, $likes->count());
    }
    
    public function test_can_convert_to_array(): void
    {
        $likes = Likes::empty();
        $like1 = $this->createLike('user-1');
        $like2 = $this->createLike('user-2');
        
        $likes = $likes->add($like1)->add($like2);
        
        $array = $likes->toArray();
        
        $this->assertCount(2, $array);
        $this->assertContainsOnlyInstancesOf(Like::class, $array);
    }
    
    // Helper method
    private function createLike(string $userId): Like
    {
        return Like::create(
            new CommentId('comment-123'),
            new UserId($userId)
        );
    }
}