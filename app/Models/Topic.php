<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\TopicFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(["name", "description", "available"])]
final class Topic extends Model
{
    /** @use HasFactory<TopicFactory> */
    use HasFactory, HasUlids;

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Mass assignable attributes (table fields)
     * Hidden from serialisation attributes (fields)
     *
     * Replaced by the use of PHP Attributes
     * protected $fillable = [ 'name', 'description', 'available',];
     * protected $hidden = [];
     */

    /**
     * Attribute (type) casting
     */
    protected function casts(): array
    {
        return [];
    }

    /**
     * Retrieve the model for a bound value using either id or ulid.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        // If a specific field was requested via the route syntax (e.g., {project:slug})
        if ($field) {
            return $this->where($field, $value)->firstOrFail();
        }

        // Check for ULID and return model that matches it
        if (is_string($value) && Str::isUlid($value)) {
            return $this->where("id", $value)->firstOrFail();
        }

        // Return model for generic id
        return $this->where($this->getKeyName(), $value)->firstOrFail();
    }
}
