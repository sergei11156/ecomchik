<?php

namespace App\Tests\Support;

final class DatabaseSpecs
{
    public static function describe(string $subject, \Closure $specs): void
    {
        \describe($subject, function () use ($specs) {
            \beforeEach(function () {
                $this->database = new TransactionalKernel();
            });

            \afterEach(function () {
                ($this->database ?? null)?->close();
            });

            $specs->call($this);
        });
    }
}
