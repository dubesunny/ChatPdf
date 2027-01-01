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
        'disk',
        'file_path',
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
        $userName = str_replace(
            ' ',
            '_',
            $this->user->name
        );

        return "documents/{$userName}_{$this->user_id}";
    }

    public function getStoragePathAttribute(): string
    {
        return "{$this->storage_directory}/{$this->file_name}";
    }
}
