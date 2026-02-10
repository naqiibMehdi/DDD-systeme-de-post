<?php

namespace App\Service;

use App\DTO\AddLikeDTO;
use App\DTO\RemoveLikeDTo;
use App\Entity\Like;
use App\Exception\CommentNotFoundException;
use App\Exception\LikeNotFoundException;
use App\Repository\CommentRepositoryInterface;
use App\Repository\LikeRepositoryInterface;
use App\ValueObject\CommentId;
use App\ValueObject\UserId;

class LikeService
{

    public function __construct(
        private CommentRepositoryInterface $commentRepository,
        private LikeRepositoryInterface $likeRepository
    ) {}

    public function addLike(AddLikeDTO $dto): Like
    {
        $commentId = new CommentId($dto->commentId);
        $userId = new UserId($dto->userId);

        $comment = $this->commentRepository->findById($commentId);

        if($comment === null){
            throw CommentNotFoundException::withId($commentId->value());
        }

        $comment->addLike($userId);

        $like = Like::create($comment->id(), $userId);

        $this->commentRepository->save($comment);

        $this->likeRepository->save($like);

        return $like;

    }

    public function removeLike(RemoveLikeDTo $dto): void
    {
        $commentId = new CommentId($dto->commentId);
        $userId = new UserId($dto->userId);

        $comment = $this->commentRepository->findById($commentId);

        if($comment === null){
            throw CommentNotFoundException::withId($commentId->value());
        }

        $like = $this->likeRepository->findByCommentAndUser($comment->id(), $userId);

        if($like === null){
            throw LikeNotFoundException::forUser($userId->value());
        }

        $comment->removeLike($userId);
        $this->likeRepository->delete($like->id());
        $this->commentRepository->save($comment);


    }
}
