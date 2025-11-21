<?php

namespace Project\Commands\FakeData;

use Faker\Generator;
use Project\Comment;
use Project\Name;
use Project\Person;
use Project\Post;
use Project\Repositories\CommentsRepositoryInterface;
use Project\Repositories\PostsRepositoryInterface;
use Project\Repositories\UsersRepositoryInterface;
use Project\UUID;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputInterface;

class PopulateDB extends Command
{
    public function __construct(
        private Generator $faker,
        private UsersRepositoryInterface $usersRepository,
        private PostsRepositoryInterface $postsRepository,
        private CommentsRepositoryInterface $commentsRepository,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('fake-data:populate-db')
            ->setDescription('Populates DB with fake data')
            ->addOption(
                'users-number',
                'u',
                InputOption::VALUE_OPTIONAL,
                'Number of users to create',
            )
            ->addOption(
                'posts-number',
                'p',
                InputOption::VALUE_OPTIONAL,
                'Number of posts to create',
            )
            ->addOption(
                'comments-number',
                'c',
                InputOption::VALUE_OPTIONAL,
                'Number of comments to create',
            );
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output,
    ): int {
        $usersNumber = 10;
        $postsNumber = 20;
        $commentsNumber = 5;

        $inputUsersNumber = $input->getOption('users-number');
        $inputPostsNumber = $input->getOption('posts-number');
        $inputCommentsNumber = $input->getOption('comments-number');

        if (!empty($inputUsersNumber)) {
            $usersNumber = $inputUsersNumber;
        }

        if (!empty($inputPostsNumber)) {
            $postsNumber = $inputPostsNumber;
        }

        if (!empty($inputCommentsNumber)) {
            $commentsNumber = $inputCommentsNumber;
        }

        $users = [];
        for ($i = 0; $i < $usersNumber; $i++) {
            $user = $this->createFakeUser();
            $users[] = $user;
            $output->writeln('User created: ' . $user->getPersonName());
        }

        $posts = [];
        foreach ($users as $user) {
            for ($i = 0; $i < $postsNumber; $i++) {
                $post = $this->createFakePost($user);
                $posts[] = $post;
                $output->writeln('Post created: ' . $post->getTitle());
            }
        }

        foreach ($posts as $post) {
            for ($i = 0; $i < $commentsNumber; $i++) {
                $comment = $this->createFakeComment($post, $users);
                $output->writeln('Comment created: ' . $comment->getText());
            }
        }

        return Command::SUCCESS;
    }

    private function createFakeUser(): Person
    {
        $user = Person::createFrom(
            // Генерируем имя пользователя
            $this->faker->userName,
            // Генерируем пароль
            $this->faker->password,
            new Name(
                // Генерируем имя
                $this->faker->firstName,
                // Генерируем фамилию
                $this->faker->lastName
            )
        );
// Сохраняем пользователя в репозиторий
        $this->usersRepository->savePerson($user);
        return $user;
    }
    private function createFakePost(Person $author): Post
    {
        $post = new Post(
            UUID::random(),
            $author,
            // Генерируем предложение не длиннее шести слов
            $this->faker->sentence(6, true),
            // Генерируем текст
            $this->faker->realText
        );
        // Сохраняем статью в репозиторий
        $this->postsRepository->savePost($post, $author);
        return $post;
    }

    private function createFakeComment(Post $post,  array $users ): Comment {
        $comment = new Comment(
            UUID::random(),
            $users[rand(0, count($users) - 1)],
            $post,
            $this->faker->realText
        );
        $this->commentsRepository->saveComment($comment);
        return $comment;
    }
}