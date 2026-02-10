<?php
// tests/Unit/Entity/PostTest.php

namespace Tests\Unit\Entity;

use PHPUnit\Framework\TestCase;
use App\Entity\Post;
use App\ValueObject\PostStatus;
use App\ValueObject\PostId;
use App\ValueObject\UserId;
use App\DTO\CreatePostDTO;

class PostTest extends TestCase
{
    public function test_can_create_post_as_draft(): void
    {
        $dto = new CreatePostDTO(
            authorId: "user-123",
            title: "Mon premier post",
            content: "Contenu du post"
        );
        
        $post = Post::create($dto);
        
        $this->assertTrue($post->status()->isDraft());
        $this->assertEquals("Mon premier post", $post->title());
    }
    
    public function test_can_publish_draft_post(): void
    {
        $dto = new CreatePostDTO(
            authorId: "user-123",
            title: "Mon post",
            content: "Contenu"
        );
        
        $post = Post::create($dto);
        $post->publish();
        
        $this->assertTrue($post->status()->isPublished());
    }
    
    public function test_published_post_can_receive_comments(): void
    {
        $dto = new CreatePostDTO(
            authorId: "user-123",
            title: "Mon post",
            content: "Contenu"
        );
        
        $post = Post::create($dto);
        $post->publish();
        
        $this->assertTrue($post->canReceiveComments());
    }
    
    public function test_draft_post_cannot_receive_comments(): void
    {
        $dto = new CreatePostDTO(
            authorId: "user-123",
            title: "Mon post",
            content: "Contenu"
        );
        
        $post = Post::create($dto);
        
        $this->assertFalse($post->canReceiveComments());
    }
}