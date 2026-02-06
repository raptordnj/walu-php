<?php

declare(strict_types=1);

namespace Walu\Support;

use BadMethodCallException;

final class FakerManager
{
    private object $faker;

    public function __construct(?string $locale = null)
    {
        $locale = $locale ?: 'en_US';

        if (class_exists(\Faker\Factory::class)) {
            $this->faker = \Faker\Factory::create($locale);
            return;
        }

        $this->faker = new Faker();
    }

    public function seed(int $seed): void
    {
        if (method_exists($this->faker, 'seed')) {
            $this->faker->seed($seed);
        }
    }

    public function raw(): object
    {
        return $this->faker;
    }

    public function __call(string $name, array $arguments): mixed
    {
        if (! method_exists($this->faker, $name)) {
            throw new BadMethodCallException("Faker method {$name} not found.");
        }

        return $this->faker->{$name}(...$arguments);
    }
}
