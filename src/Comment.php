<?php

namespace Project;
class Comment
{
    public function __construct(
        private UUID $commentUUID,
        private UUID $commentAuthorUUID,
        private UUID $postUUID,
        private string $text
    ) {}

    public function __toString() {
        return 'Comment text: ' . $this->text;
    }

    public function getCommentUUID(): UUID
    {
        return $this->commentUUID;
    }

    public function getCommentAuthorUUID(): UUID {
        return $this->commentAuthorUUID;
    }

    public function getPostUUID(): UUID {
        return $this->postUUID;
    }

    public function getText(): string {
        return $this->text;
    }
}