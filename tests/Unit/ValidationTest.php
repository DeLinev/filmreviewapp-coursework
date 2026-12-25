<?php

use models\Film;
use models\Person;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ValidationTest extends TestCase
{
    private const FILM = [
        'title' => 'A Winter Morning',
        'releaseDate' => '2024-02-29',
        'runtime' => '98',
        'plot' => 'A photographer returns home.',
    ];

    public function testFilmAcceptsALeapDayAndMultibyteTitle(): void
    {
        self::assertSame([], Film::validate(['title' => str_repeat('雪', 255)] + self::FILM));
    }

    public static function invalidFilmFields(): iterable
    {
        yield 'long title' => ['title', str_repeat('雪', 256)];
        yield 'not a leap year' => ['releaseDate', '2023-02-29'];
        yield 'non-ISO date' => ['releaseDate', '29/02/2024'];
        yield 'zero runtime' => ['runtime', '0'];
        yield 'negative runtime' => ['runtime', '-1'];
        yield 'fractional runtime' => ['runtime', '3.5'];
        yield 'missing plot' => ['plot', ''];
    }

    #[DataProvider('invalidFilmFields')]
    public function testFilmReportsTheInvalidField(string $field, string $value): void
    {
        $errors = Film::validate([$field => $value] + self::FILM);
        self::assertSame([$field], array_keys($errors));
    }

    public function testPersonNeedsOnlyAName(): void
    {
        self::assertSame([], Person::validate(['fullname' => 'Agnès Varda']));
        self::assertArrayHasKey('fullname', Person::validate([]));
    }

    public function testPersonReportsAllInvalidFieldsTogether(): void
    {
        $errors = Person::validate([
            'fullname' => str_repeat('A', 101),
            'birthdate' => '2000-02-30',
            'deathdate' => '2020-13-01',
            'biography' => ['invalid'],
        ]);
        self::assertEqualsCanonicalizing(
            ['fullname', 'birthdate', 'deathdate', 'biography'],
            array_keys($errors)
        );
    }
}
