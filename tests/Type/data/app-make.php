<?php

namespace AppMake;

use Illuminate\Support\Facades\App;
use Larastan\Larastan\ApplicationResolver;

use function PHPStan\Testing\assertType;

function test(): void
{
    assertType(ApplicationResolver::class, App::make(ApplicationResolver::class));
    assertType(ApplicationResolver::class, App::makeWith(ApplicationResolver::class));
}

/**
 * @template T of object
 * @param class-string<T> $class
 */
function make(string $class): void
{
    assertType('T of object (function AppMake\make(), argument)', App::make($class));
    assertType('T of object (function AppMake\make(), argument)', App::makeWith($class));
}
