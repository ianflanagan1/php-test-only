<?php

declare(strict_types=1);

namespace IanFlanagan\PhpTestOnly\Core;

use Attribute;

/**
 * Marks a class as code that no program runs, only tests: a fake when the class implements a
 * port, and test support, such as the shared equality assertion or a test data builder,
 * otherwise. It says what the code can't show, which code is meant to call it, so that a class
 * written test-first, which only its tests reach until something wires it, keeps the role its
 * own code gives it, and a program that reaches a marked class is reported rather than changing
 * the class's role. It declares nothing and does nothing: only the checks read it.
 */
#[Attribute(Attribute::TARGET_CLASS)]
final readonly class TestOnly
{
}
