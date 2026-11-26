<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

class ModelChangesBuilder
{
    public function build(
        Model $model
    ): array
    {
        $before = $model->getPrevious();
        $after = $model->getChanges();
        unset($before['updated_at'], $after['updated_at']);

        return [
            'attributes' => $after,
            'old' => $before,
        ];
    }
}