<?php

namespace App\Service;

use App\DTO\AddCommentDTO;
use App\Entity\Comment;
use App\Exception\CannotCommentException;
use App\Exception\PostNotFoundException;
use App\Repository\CommentRepositoryInterface;
use App\Repository\PostRepositoryInterface;
use App\ValueObject\CommentContent;
use App\ValueObject\PostId;
use App\ValueObject\UserId;

class CommentService {

    public function __construct(
        private PostRepositoryInterface $postRepository,
        private CommentRepositoryInterface $commentRepository
    ){}

    public function addComment(AddCommentDTO $dto): Comment
    {
        $postId = new PostId($dto->postId);
        $authorId = new UserId($dto->authorId);
        $commentContent = new CommentContent($dto->content);

        $post = $this->postRepository->findById($postId);


        if($post === null){
            throw PostNotFoundException::withId($dto->postId);
        }

        if(!$post->canReceiveComments()){
            throw new CannotCommentException();
        }

        $comment = Comment::create($postId, $authorId, $commentContent);

        $this->commentRepository->save($comment);

        return $comment;
    }
}