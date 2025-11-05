<?php

namespace Project;

class Post
{
    public function __construct(
        private UUID $postUUID,
        private Person $person,
        private string $title,
        private string $text
    )
    {
    }

    public function __toString()
    {
        return 'Post title: ' . $this->title . ' - Post text: ' . $this->text;
    }

    public function getPostPerson(): Person
    {
        return $this->person;
    }

    public function getPostUUID(): UUID
    {
        return $this->postUUID;
    }

    public function getPostUUIDString(): string
    {
        return (string)$this->postUUID;
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    public function getText(): string {
        return $this->text;
    }

}