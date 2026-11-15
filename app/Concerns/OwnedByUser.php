<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Resolves route bindings only among the records of the signed-in user, so a record of
 * another user is a 404 and keys that are unique per user (slugs, project keys) are safe
 * to use in URLs.
 *
 * @mixin Model
 */
trait OwnedByUser
{
    /**
     * Retrieve the model for a bound value.
     *
     * @param  mixed  $value
     * @param  string|null  $field
     */
    public function resolveRouteBinding($value, $field = null): ?Model
    {
        return $this->newQuery()
            ->where('user_id', auth()->id())
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }
}
