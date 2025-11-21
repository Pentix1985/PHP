<?php

namespace Project\Commands\Posts;

use Project\Exceptions\InvalidArgumentException;
use Project\Exceptions\PostNotFoundException;
use Project\Repositories\PostsRepositoryInterface;
use Project\UUID;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;
use Symfony\Component\Console\Input\InputInterface;

class DeletePost extends Command
{
    public function __construct(
        private PostsRepositoryInterface $postsRepository
    ){
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('posts:delete')
            ->setDescription('Deletes a post')
            ->addArgument(
                'uuid',
                InputArgument::REQUIRED,
                'UUID of a post to delete'
            )
            // Добавили опцию
            ->addOption(
            // Имя опции
            'check-existence',
            // Сокращённое имя
            'c',
            // Опция не имеет значения
            InputOption::VALUE_NONE,
            // Описание
            'Check if post actually exists',
    );
    }

    /**
     * @throws InvalidArgumentException
     */
    protected function execute(
        InputInterface $input,
        OutputInterface $output,
    ): int {
        $question = new ConfirmationQuestion(
            // Вопрос для подтверждения
            'Delete post [Y/n]? ',
            // По умолчанию не удалять
            false
        );
        // Ожидаем подтверждения
        if (!$this->getHelper('question')
            ->ask($input, $output, $question)
        ) {
            // Выходим, если удаление не подтверждено
            return Command::SUCCESS;
        }
        // Получаем UUID статьи
        $uuid = new UUID($input->getArgument('uuid'));

        // Если опция проверки существования статьи установлена
        if ($input->getOption('check-existence')) {
            try {
                // Пытаемся получить статью
                $this->postsRepository->getPostByUUID($uuid);
            } catch (PostNotFoundException $e) {
                // Выходим, если статья не найдена
                $output->writeln($e->getMessage());
                return Command::FAILURE;
            }
        }

        // Удаляем статью из репозитория
        $this->postsRepository->deletePostByUUID($uuid);
        $output->writeln("Post $uuid deleted");
        return Command::SUCCESS;
    }
}