<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    public const STATUS_TODO = 'todo';
    public const STATUS_DOING = 'doing';
    public const STATUS_DONE = 'done';

    public const STATUSES = [
        self::STATUS_TODO,
        self::STATUS_DOING,
        self::STATUS_DONE,
    ];

    protected $fillable = [
        "title",
        "is_complete",
        "status",
        "due_date",
        "user_id",
        "file",
        "file_original_name",
    ];

    protected $casts = [
        "is_complete" => "boolean",
        "due_date" => "date",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Only tasks that are not done yet and whose due date has passed.
     */
    public function scopeOverdue($query)
    {
        return $query->whereNotNull('due_date')
            ->where('due_date', '<', now()->toDateString())
            ->where('status', '!=', self::STATUS_DONE);
    }

    public function scopeStatus($query, ?string $status)
    {
        if (! $status || ! in_array($status, self::STATUSES, true)) {
            return $query;
        }

        return $query->where('status', $status);
    }

    /**
     * Whether the task is overdue (has a due date in the past and isn't done).
     */
    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date
            && $this->status !== self::STATUS_DONE
            && $this->due_date->lt(now()->startOfDay());
    }

    /**
     * Public URL for the attached file, if any.
     *
     * Served through our own route (see TodoFileController) so it works
     * even when the "public/storage" symlink hasn't been created.
     */
    public function getFileUrlAttribute(): ?string
    {
        return $this->file ? route('todo-files.show', $this->id) : null;
    }
}
