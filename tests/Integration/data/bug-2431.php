<?php

namespace Bug2431;

use Illuminate\Support\Facades\Http;

function test(): void
{
    Http::asMultipart()->post('localhost', [
        [
            'name' => 'a',
            'contents' => 'a',
        ],
    ]);

    Http::asMultipart()->post('localhost', [
        [
            'name' => 'a',
            'contents' => 'a',
        ],
        [
            'name' => 'b',
            'contents' => 'b',
        ],
    ]);
}

/** @param list<array{name: string, contents: scalar|null, filename?: string}> $parts */
function sendMultipart(array $parts): void
{
    Http::asMultipart()->post('localhost', $parts);
    Http::asMultipart()->put('localhost', $parts);
    Http::asMultipart()->patch('localhost', $parts);
    Http::asMultipart()->delete('localhost', $parts);
}
