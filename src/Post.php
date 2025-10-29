<?php

namespace Project;

class Post
{
    public function __construct(
        private UUID $postUUID,
        private UUID $postAuthorUUID,
        private string $title,
        private string $text
    )
    {
    }

    public function __toString()
    {
        return 'Post title: ' . $this->title . ' - Post text: ' . $this->text;
    }

    /**
     * @return UUID
     */
    public function getPostAuthorUUID(): UUID
    {
        return $this->postAuthorUUID;
    }

    public function getPostUUID(): UUID
    {
        return $this->postUUID;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

//    public function getPostAuthor(): Person
//    {
//        return $this->person;
//    }

    public function getText(): string {
        return $this->text;
    }

}