<?php

namespace ProjectTests\Container;

use PHPUnit\Framework\TestCase;
use Project\Container\DIContainer;
use Project\Container\SomeClassWithParameter;
use Project\Exceptions\NotFoundException;
use Project\Container\SomeClassWithoutDependencies;
use Project\Repositories\InMemoryUsersRepository;
use Project\Repositories\UsersRepositoryInterface;

class DIContainerTest extends TestCase
{
    public function testItThrowsAnExceptionIfCannotResolveType(): void
    {
        // Создаём объект контейнера
        $container = new DIContainer();
        // Описываем ожидаемое исключение
        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage(
            'Cannot resolve type: ProjectTests\Container\SomeClass'
        );
        // Пытаемся получить объект несуществующего класса
        $container->get(SomeClass::class);
    }

    /**
     * @throws NotFoundException
     */
    public function testItResolvesClassWithoutDependencies(): void
    {
        $container = new DIContainer();

        $SomeClassWithoutDependencies = $container->get(SomeClassWithoutDependencies::class);

        $this->assertInstanceOf(SomeClassWithoutDependencies::class, $SomeClassWithoutDependencies);
    }

    /**
     * @throws NotFoundException
     */
    public function testItResolvesClassByContract(): void
    {
        $container = new DIContainer();

        $container->bind(
            UsersRepositoryInterface::class,
            InMemoryUsersRepository::class
        );

        $inMemoryUsersRepository = $container->get(UsersRepositoryInterface::class);

        $this->assertInstanceOf(UsersRepositoryInterface::class, $inMemoryUsersRepository);
    }

    public function testItReturnsPredefinedObject(): void
    {
        $container = new DIContainer();

        $container->bind(
            SomeClassWithParameter::class,
            new SomeClassWithParameter(55)
        );

        // Пытаемся получить объект типа SomeClassWithParameter
        $object = $container->get(SomeClassWithParameter::class);
        // Проверяем, что контейнер вернул
        // объект того же типа
        $this->assertInstanceOf(
            SomeClassWithParameter::class,
            $object
        );
        // Проверяем, что контейнер вернул
        // тот же самый объект
        $this->assertSame(55, $object->value());
    }

    /**
     * @throws NotFoundException
     */
    public function testItResolvesClassWithDependencies(): void
    {
        $container = new DIContainer();

        // Устанавливаем правило получения
        // объекта типа SomeClassWithParameter
        $container->bind(
            SomeClassWithParameter::class,
            new SomeClassWithParameter(42)
        );
        // Пытаемся получить объект типа ClassDependingOnAnother
        $object = $container->get(ClassDependingOnAnother::class);
        // Проверяем, что контейнер вернул
        // объект нужного нам типа
        $this->assertInstanceOf(
            ClassDependingOnAnother::class,
            $object
        );
    }

    public function testIsHasReturnTrue(): void
    {
        $container = new DIContainer();

        $container->bind(
            SomeClassWithoutDependencies::class,
            new SomeClassWithoutDependencies()
        );

        $this->assertTrue($container->has(SomeClassWithoutDependencies::class));
    }

    public function testIsHasReturnFalse(): void
    {
        $container = new DIContainer();

        $container->bind(
            SomeClassWithoutDependencies::class,
            new SomeClassWithoutDependencies()
        );

        $this->assertFalse($container->has(SomeClassWithDependencies::class));
    }
}