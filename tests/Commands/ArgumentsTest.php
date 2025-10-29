<?php

namespace ProjectTests\Commands;
use PHPUnit\Framework\TestCase;
use Project\Commands\Arguments;
use Project\Exceptions\ArgumentsException;

class ArgumentsTest extends TestCase
{
    /**
     * @throws ArgumentsException
     */
    public function testItReturnsArgumentsValueByName(): void
    {
        // Подготовка
        $arguments = new Arguments(['some_key' => 'some_value']);
        // Действие
        $value = $arguments->get('some_key');
        // Проверка
        $this->assertEquals('some_value', $value);
    }

    public function testIsSkipEmptyStringArgumentValue(): void
    {
        $arguments = new Arguments(['0' => '']);
        $this->assertInstanceOf(Arguments::class, $arguments);
    }

    public function testItThrowsAnExceptionWhenArgumentIsAbsent(): void
    {
        // Подготавливаем объект с пустым набором данных
        $arguments = new Arguments([]);
        // Описываем тип ожидаемого исключения
        $this->expectException(ArgumentsException::class);
        // и его сообщение
        $this->expectExceptionMessage("No such argument: some_key");
        // Выполняем действие, приводящее к выбрасыванию исключения
        $arguments->get('some_key');
    }

    public function testIsReturnsSelfArrayArguments(): void
    {
        $arguments = new Arguments([]);
        $value = $arguments->fromArgv(['some_key' => 123]);
        $this->assertInstanceOf(Arguments::class, $value);
    }

    public function testIsReturnValueIfArgCountTwo(): void
    {
        $arguments = new Arguments([]);
        $value = $arguments->fromArgv(['some_key' => '1=Vova']);
        $this->assertInstanceOf(Arguments::class, $value);
    }

    public function testItReturnsValuesAsStrings(): void
    {
        $arguments = new Arguments(['some_key' => 123]);
        $value = $arguments->get('some_key');
        // Проверяем значение и тип
        $this->assertSame('123', $value);
        // Можно также явно проверить,
        // что значение является строкой
        $this->assertIsString($value);
    }

    // Провайдер данных
    public function argumentsProvider(): iterable
    {
        return [
            ['some_string', 'some_string'], // Тестовый набор
            // Первое значение будет передано
            // в тест первым аргументом,
            // второе значение будет передано
            // в тест вторым аргументом
            [' some_string', 'some_string'], // Тестовый набор №2
            [' some_string ', 'some_string'],
            [123, '123'],
            [12.3, '12.3'],
        ];
    }
    // Связываем тест с провайдером данных с помощью аннотации @dataProvider
    // У теста два агрумента
    // В одном тестовом наборе из провайдера данных два значения

    /**
     * @dataProvider argumentsProvider
     */
    public function testItConvertsArgumentsToStrings(
        $inputValue,
        $expectedValue
    ): void {
        // Подставляем первое значение из тестового набора
        $arguments = new Arguments(['some_key' => $inputValue]);
        $value = $arguments->get('some_key');
        // Сверяем со вторым значением из тестового набора
        $this->assertEquals($expectedValue, $value);
    }


}