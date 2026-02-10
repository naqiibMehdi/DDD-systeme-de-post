<?php
// tests/Unit/ValueObject/CommentContentTest.php

namespace Tests\Unit\ValueObject;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use App\ValueObject\CommentContent;

class CommentContentTest extends TestCase
{
    public function test_can_create_valid_comment_content(): void
    {
        $content = new CommentContent("Ceci est un commentaire valide");
        
        $this->assertEquals("Ceci est un commentaire valide", $content->value());
    }
    
    public function test_cannot_create_empty_comment(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Le commentaire ne peut pas être vide");
        
        new CommentContent("");
    }
    
    public function test_cannot_create_too_short_comment(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Le commentaire doit contenir au moins 10 caractères");
        
        new CommentContent("Court");
    }
    
    public function test_cannot_create_too_long_comment(): void
    {
        $this->expectException(InvalidArgumentException::class);
        
        new CommentContent(str_repeat("a", 501));
    }
}