<?php

namespace App\ValueObject;

use App\Entity\Like;
use App\Exception\AlreadyLikedException;
use App\Exception\LikeNotFoundException;
use InvalidArgumentException;

final class Likes {

    public function __construct(private array $likes = [])
    {

    }


    public static function empty(): self
    {
        return new self();
    }

    /**
     * @param Like[] $likes
     * @return Likes
     */
    public static function fromArray(array $likes): self|InvalidArgumentException
    {
        foreach($likes as $like){
            if(!$like instanceof Like){
                throw new InvalidArgumentException("Tous les éléments doivent être une isntance de Like");
            }
        }

        return new self($likes);
    }

    public function toArray(): array
    {
        return $this->likes;
    }

    public function add(Like $like): self|AlreadyLikedException
    {
        if($this->hasLikedBy($like->userId())){
            throw AlreadyLikedException::forUser($like->userId()->value());
        }

        $newLikes = $this->likes;
        $newLikes[] = $like;

        return new self($newLikes);
    }

    public function remove(UserId $userId): self
    {
        if(!$this->hasLikedBy($userId)){
            throw LikeNotFoundException::forUser($userId->value());
        }

        $filterLikes = array_filter($this->likes, fn($like) => $like->userId()->value() !== $userId->value());

        return new self($filterLikes);
    }

    public function count(): int
    {
        return count($this->likes);
    }

    public function hasLikedBy(UserId $userId): bool
    {
        foreach($this->likes as $like){
            if($like->userId()->equals($userId)){
                return true;
            }
        }

        return false;
    }

}