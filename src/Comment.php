<?php

namespace Project;
class Comment
{
    public function __construct(
        private UUID $commentUUID,
        private Person $person,
        private Post $post,
        private string $text
    ) {}

    public function __toString() {
        return 'Comment text: ' . $this->text;
    }

    public function getCommentUUID(): UUID
    {
        return $this->commentUUID;
    }

    public function getPerson(): Person
    {
        return $this->person;
    }

    public function getCommentUUIDString(): string
    {
        return (string)$this->commentUUID;
    }

    public function getPost(): Post {
        return $this->post;
    }

    public function getText(): string {
        return $this->text;
    }
}