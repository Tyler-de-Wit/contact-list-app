<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\MessageFactory;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Message extends Model
{
    /** @use HasFactory<MessageFactory> */
    use HasFactory, HasUlids;

    /**
     * Mass assignable attributes (table fields)
     */
    protected $fillable = [
        "name",
        "email",
        "subject",
        "topic_id",
        "contact_id",
        "user_id",
        "message",
        "read_at",
    ];

    /**
     * Hidden from serialisation attributes (fields)
     */
    protected $hidden = [];

    /**
     * Message is read
     *
     * Returns True if the message has been read
     */
    public function isRead(): bool
    {
        return isset($this->read_at) && $this->read_at;
    }

    /**
     * Attribute (type) casting
     */
    protected function casts(): array
    {
        return [
            "read_at" => "datetime",
        ];
    }

    /**
     * Get the contact that owns this message.
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * Get the topic that owns this message.
     */
    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /**
     * Get the user that owns this message.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
