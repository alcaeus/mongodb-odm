<?php

declare(strict_types=1);

namespace Doctrine\ODM\MongoDB\Persisters\Write;

use MongoDB\DeleteResult;
use MongoDB\InsertManyResult;
use MongoDB\UpdateResult;

/**
 * Sends write operations to the server, one command per operation.
 *
 * @internal
 */
final class WriteExecutor
{
    public function insertMany(InsertMany $operation): InsertManyResult
    {
        return $operation->collection->insertMany($operation->documents, $operation->options);
    }

    public function updateOne(UpdateOne $operation): UpdateResult
    {
        return $operation->collection->updateOne($operation->filter, $operation->update, $operation->options);
    }

    public function deleteOne(DeleteOne $operation): DeleteResult
    {
        return $operation->collection->deleteOne($operation->filter, $operation->options);
    }
}
