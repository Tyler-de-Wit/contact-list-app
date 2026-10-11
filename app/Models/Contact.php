<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

final class Contact extends Model
{
    use HasFactory, HasUlids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        "user_id",
        "companies_id",
        "first_name",
        "last_name",
        "email",
        "phone_number",
        "notes",
        "archived",
    ];

    /**
     * Get the company that owns the contact.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, "companies_id");
    }

    /**
     * Get the user that owns the contact.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Set the contact as archived in the database.
     */
    public function archive()
    {
        $this->update(["archived" => 1]);
    }

    /**
     * Restore the contact from being archived in the database.
     */
    public function restore()
    {
        $this->update(["archived" => 0]);
    }
}
