<?php

declare(strict_types=1);

namespace Doctrine\ODM\MongoDB\Persisters\Write;

use MongoDB\Collection;

/** @internal */
final readonly class InsertMany
{
    /**
     * @param list<array<string, mixed>> $documents
     * @param array<string, mixed>       $options
     */
    public function __construct(
        public Collection $collection,
        public array $documents,
        public array $options,
    ) {
    }
}
