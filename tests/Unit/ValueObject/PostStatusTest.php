<?php
// tests/Unit/ValueObject/PostStatusTest.php

namespace Tests\Unit\ValueObject;

use PHPUnit\Framework\TestCase;
use App\ValueObject\PostStatus;
use InvalidArgumentException;

class PostStatusTest extends TestCase
{
    public function test_can_create_draft_status(): void
    {
        $status = PostStatus::draft();
        
        $this->assertTrue($status->isDraft());
        $this->assertFalse($status->isPublished());
    }
    
    public function test_can_create_published_status(): void
    {
        $status = PostStatus::published();
        
        $this->assertTrue($status->isPublished());
        $this->assertFalse($status->isDraft());
    }
    
    public function test_two_same_statuses_are_equal(): void
    {
        $status1 = PostStatus::draft();
        $status2 = PostStatus::draft();
        
        $this->assertTrue($status1->equals($status2));
    }
}