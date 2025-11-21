<?php

namespace ProjectTests\Helper;

use Faker\Factory;
use Faker\Generator;
use Project\Comment;
use Project\Like;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\UUID;

class TestUtils
{

    private Generator $faker;

    public function __construct()
    {
        $this->faker = Factory::create('ru_RU');;
    }

    public function getDefaultGenerators(): Generator
    {
        return $this->faker;
    }

    public function getSomePerson(): Person
    {
        return new Person(
            UUID::random(),
            hash('sha256', (string)UUID::random() . 'some_password'),
            $this->faker->userName(),
            $this->getSomeName(),
        );
    }

    public function getSomeName(): Name
    {
        return new Name(
            $this->faker->firstName(),
            $this->faker->lastName()
        );
    }

    public function getSomeLike(): Like
    {
        return new Like(
            UUID::random(),
            $this->getSomePerson()
        );
    }

    public function getSomePost(): Post
    {
        return new Post(
            UUID::random(),
            $this->getSomePerson(),
            $this->faker->title(),
            $this->faker->text()
        );
    }

    public function getSomeComment(): Comment
    {
        return new Comment(
            UUID::random(),
            $this->getSomePerson(),
            $this->getSomePost(),
            $this->faker->text()
        );
    }
}