<?php

namespace Tests\Unit\Service;

use PHPUnit\Framework\TestCase;
use App\Service\LikeService;
use App\Repository\CommentRepositoryInterface;
use App\Repository\LikeRepositoryInterface;
use App\DTO\AddLikeDTO;
use App\DTO\RemoveLikeDTO;
use App\Entity\Comment;
use App\Entity\Like;
use App\ValueObject\PostId;
use App\ValueObject\UserId;
use App\ValueObject\CommentId;
use App\ValueObject\CommentContent;
use App\Exception\CommentNotFoundException;
use App\Exception\AlreadyLikedException;
use App\Exception\LikeNotFoundException;

class LikeServiceTest extends TestCase
{
    private CommentRepositoryInterface $commentRepository;
    private LikeRepositoryInterface $likeRepository;
    private LikeService $service;
    
    protected function setUp(): void
    {
        $this->commentRepository = $this->createMock(CommentRepositoryInterface::class);
        $this->likeRepository = $this->createMock(LikeRepositoryInterface::class);
        $this->service = new LikeService(
            $this->commentRepository,
            $this->likeRepository
        );
    }
    
    public function test_can_add_like_to_comment(): void
    {
        $comment = $this->createComment();
        
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($comment);
        
        $this->likeRepository
            ->expects($this->once())
            ->method('save');
        
        $dto = new AddLikeDTO(
            commentId: $comment->id()->value(),
            userId: 'user-789'
        );
        
        $like = $this->service->addLike($dto);
        
        $this->assertInstanceOf(Like::class, $like);
        $this->assertEquals('user-789', $like->userId()->value());
    }
    
    public function test_cannot_add_like_to_non_existent_comment(): void
    {
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn(null);
        
        $this->expectException(CommentNotFoundException::class);
        $this->expectExceptionMessage("Commentaire avec l'ID comment-999 non trouvé");
        
        $dto = new AddLikeDTO(
            commentId: 'comment-999',
            userId: 'user-789'
        );
        
        $this->service->addLike($dto);
    }
    
    public function test_cannot_like_same_comment_twice(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-789');
        
        // L'utilisateur a déjà liké
        $comment->addLike($userId);
        
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($comment);
        
        $this->expectException(AlreadyLikedException::class);
        
        $dto = new AddLikeDTO(
            commentId: $comment->id()->value(),
            userId: 'user-789'
        );
        
        $this->service->addLike($dto);
    }
    
    public function test_can_remove_like_from_comment(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-789');
        
        // L'utilisateur a liké
        $comment->addLike($userId);
        
        $like = Like::create($comment->id(), $userId);
        
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($comment);
        
        $this->likeRepository
            ->expects($this->once())
            ->method('findByCommentAndUser')
            ->willReturn($like);
        
        $this->likeRepository
            ->expects($this->once())
            ->method('delete')
            ->with($this->equalTo($like->id()));
        
        $dto = new RemoveLikeDTO(
            commentId: $comment->id()->value(),
            userId: 'user-789'
        );
        
        $this->service->removeLike($dto);
    }
    
    public function test_cannot_remove_like_from_non_existent_comment(): void
    {
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn(null);
        
        $this->expectException(CommentNotFoundException::class);
        
        $dto = new RemoveLikeDTO(
            commentId: 'comment-999',
            userId: 'user-789'
        );
        
        $this->service->removeLike($dto);
    }
    
    public function test_cannot_remove_non_existent_like(): void
    {
        $comment = $this->createComment();
        
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($comment);
        
        $this->likeRepository
            ->expects($this->once())
            ->method('findByCommentAndUser')
            ->willReturn(null);
        
        $this->expectException(LikeNotFoundException::class);
        
        $dto = new RemoveLikeDTO(
            commentId: $comment->id()->value(),
            userId: 'user-999'
        );
        
        $this->service->removeLike($dto);
    }
    
    public function test_like_is_saved_in_repository(): void
    {
        $comment = $this->createComment();
        
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($comment);
        
        // Vérifier que save() est appelé exactement une fois
        $this->likeRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Like::class));
        
        $dto = new AddLikeDTO(
            commentId: $comment->id()->value(),
            userId: 'user-789'
        );
        
        $this->service->addLike($dto);
    }
    
    public function test_comment_is_updated_after_adding_like(): void
    {
        $comment = $this->createComment();
        
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($comment);
        
        // Vérifier que le commentaire est sauvegardé (avec le nouveau like)
        $this->commentRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->equalTo($comment));
        
        $this->likeRepository
            ->expects($this->once())
            ->method('save');
        
        $dto = new AddLikeDTO(
            commentId: $comment->id()->value(),
            userId: 'user-789'
        );
        
        $this->service->addLike($dto);
    }
    
    public function test_comment_is_updated_after_removing_like(): void
    {
        $comment = $this->createComment();
        $userId = new UserId('user-789');
        $comment->addLike($userId);
        
        $like = Like::create($comment->id(), $userId);
        
        $this->commentRepository
            ->expects($this->once())
            ->method('findById')
            ->willReturn($comment);
        
        $this->likeRepository
            ->expects($this->once())
            ->method('findByCommentAndUser')
            ->willReturn($like);
        
        // Vérifier que le commentaire est sauvegardé (avec le like retiré)
        $this->commentRepository
            ->expects($this->once())
            ->method('save')
            ->with($this->equalTo($comment));
        
        $dto = new RemoveLikeDTO(
            commentId: $comment->id()->value(),
            userId: 'user-789'
        );
        
        $this->service->removeLike($dto);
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