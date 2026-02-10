<?php
// tests/Unit/Service/CommentServiceTest.php

namespace Tests\Unit\Service;

use PHPUnit\Framework\TestCase;
use App\Service\CommentService;
use App\Repository\PostRepositoryInterface;
use App\Repository\CommentRepositoryInterface;
use App\DTO\AddCommentDTO;
use App\Entity\Post;
use App\ValueObject\PostId;
use App\Exception\PostNotFoundException;
use App\Exception\CannotCommentException;

class CommentServiceTest extends TestCase
{
    private PostRepositoryInterface $postRepository;
    private CommentRepositoryInterface $commentRepository;
    private CommentService $service;
    
    protected function setUp(): void
    {
        $this->postRepository = $this->createMock(PostRepositoryInterface::class);
        $this->commentRepository = $this->createMock(CommentRepositoryInterface::class);
        $this->service = new CommentService(
            $this->postRepository,
            $this->commentRepository
        );
    }
    
    public function test_can_add_comment_to_published_post(): void
    {
        $post = $this->createPublishedPost();
        
        $this->postRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($post);
            
        $this->commentRepository
            ->expects($this->once())
            ->method('save');
        
        $dto = new AddCommentDTO(
            postId: "post-123",
            authorId: "user-456",
            content: "Super article, merci pour le partage !"
        );
        
        $comment = $this->service->addComment($dto);
        
        $this->assertNotNull($comment);
    }
    
    public function test_cannot_add_comment_to_draft_post(): void
    {
        $post = $this->createDraftPost();
        
        $this->postRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($post);
        
        $this->expectException(CannotCommentException::class);
        
        $dto = new AddCommentDTO(
            postId: "post-123",
            authorId: "user-456",
            content: "Tentative de commentaire"
        );
        
        $this->service->addComment($dto);
    }

    public function test_cannot_add_comment_if_post_not_exist(): void
    {
        
        $this->postRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn(null);
        
        $this->expectException(PostNotFoundException::class);
        
        $dto = new AddCommentDTO(
            postId: "post-123",
            authorId: "user-456",
            content: "Tentative de commentaire"
        );
        
        $this->service->addComment($dto);
    }
    
    private function createPublishedPost(): Post
    {
        $dto = new \App\DTO\CreatePostDTO(
            authorId: "user-123",
            title: "Post publié",
            content: "Contenu"
        );
        $post = Post::create($dto);
        $post->publish();
        return $post;
    }
    
    private function createDraftPost(): Post
    {
        $dto = new \App\DTO\CreatePostDTO(
            authorId: "user-123",
            title: "Post brouillon",
            content: "Contenu"
        );
        return Post::create($dto);
    }
}