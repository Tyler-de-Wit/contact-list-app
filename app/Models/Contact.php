<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

final class Contact extends Model
{
    use HasFactory, HasUlids;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'companies_id',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'notes',
        'archived',
    ];

    /**
     * Get the company that owns the contact.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'companies_id');
    }

    /**
     * Get the user that owns the contact.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the messages for the contact.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Set the contact as archived in the database.
     */
    public function archive(): void
    {
        $this->update(['archived' => 1]);
    }

    /**
     * Restore the contact from being archived in the database.
     */
    public function restore(): void
    {
        $this->update(['archived' => 0]);
    }

    /**
     * Scope a query to only include unarchived contacts.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('archived', 0);
    }

    /**
     * Scope a query to only include archived contacts.
     */
    public function scopeArchived(Builder $query): Builder
    {
        return $query->where('archived', 1);
    }

    /**
     * Scope a query to only include contacts belonging to the authenticated user.
     */
    public function scopeForCurrentUser(Builder $query): Builder
    {
        return $query->where('user_id', Auth::id());
    }
}
