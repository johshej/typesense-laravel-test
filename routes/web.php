<?php

use Illuminate\Support\Facades\Route;
use Typesense\Client;
use Typesense\Exceptions\ObjectAlreadyExists;

Route::get('/', function () {
    $client = new Client([
        'api_key' => config('services.typesence.api_key'),
        'nodes' => [
            [
                'host' => config('services.typesence.host'),
                'port' => config('services.typesence.port'),
                'protocol' => config('services.typesence.protocol'),
            ]
        ],
        'connection_timeout_seconds' => 3,
    ]);

    $bookSchema = [
        'name' => 'books',
        'fields' => [
            [ 'name' => 'title', 'type' => 'string'],
            [ 'name' => 'author', 'type' => 'string[]'],
            [ 'name' => 'publication_year', 'type' => 'int32'],
            [ 'name' => 'ratings_count', 'type' => 'int32'],
            [ 'name' => 'average_rating', 'type' => 'float'],
        ],
        'default_sorting_field' => 'ratings_count'
    ];

    // Create the collection if it doesn't already exist
    try {
        $client->collections->create($bookSchema);
    } catch (ObjectAlreadyExists $e) {
        // Ignore if the collection already exists to make this route idempotent
    }
    $books = file_get_contents(base_path("books.jsonl"));
    $client->collections['books']->documents->import($books);
    return 'books imported';
    // to test, do this in the terminal:
    // curl -X GET "http://localhost:8108/collections/books" -H "X-TYPESENSE-API-KEY: xyz"
});
