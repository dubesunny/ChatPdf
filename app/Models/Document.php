<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $fillable = [
        'user_id',
        'original_name',
        'file_name',
        'mime_type',
        'file_size',
        'total_pages',
        'status',
        'error_message',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'total_pages' => 'integer',
            'processed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function chunks(): HasMany
    {
        return $this->hasMany(DocumentChunk::class);
    }

    public function getStorageDirectoryAttribute(): string
    {
        return "documents/user_{$this->user_id}";
    }

    public function getStoragePathAttribute(): string
    {
        return "{$this->storage_directory}/{$this->file_name}";
    }

    public function getFormattedFileSizeAttribute(): string
    {
        $fileSize = (int) $this->file_size;

        if ($fileSize < 1024 * 1024) {
            return number_format(max(1, $fileSize / 1024), 0).' KB';
        }

        return number_format($fileSize / (1024 * 1024), 1).' MB';
    }
}
