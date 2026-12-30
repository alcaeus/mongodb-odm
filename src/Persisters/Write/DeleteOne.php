<?php

declare(strict_types=1);

namespace Doctrine\ODM\MongoDB\Persisters\Write;

use MongoDB\Collection;

/** @internal */
final readonly class DeleteOne
{
    /**
     * @param array<string, mixed> $filter
     * @param array<string, mixed> $options
     */
    public function __construct(
        public Collection $collection,
        public array $filter,
        public array $options,
    ) {
    }
}
