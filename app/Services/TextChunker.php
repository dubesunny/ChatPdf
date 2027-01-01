<?php

namespace App\Services;

class TextChunker
{
    public function __construct(private int $chunkSize = 1000, private int $overlap = 200)
    {
        throw new \Exception('Not implemented');
    }
}
