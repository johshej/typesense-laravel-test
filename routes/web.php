<?php

use Illuminate\Support\Facades\Route;
use Typesense\Client;
use Typesense\Exceptions\ObjectAlreadyExists;

Route::get('/create-collection', function () {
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
            [ 'name' => 'authors', 'type' => 'string[]'],
            [ 'name' => 'publication_year', 'type' => 'int32'],
            [ 'name' => 'ratings_count', 'type' => 'int32'],
            [ 'name' => 'average_rating', 'type' => 'float'],
        ],
        'default_sorting_field' => 'ratings_count'
    ];

    // delete the collection if it already exists
    $client->collections['books']->delete();

    // Create the collection if it doesn't already exist
    try {
        $client->collections->create($bookSchema);
    } catch (ObjectAlreadyExists $e) {
        // Ignore if the collection already exists to make this route idempotent
    }
    return 'collection created';
    // to test, do this in the terminal:
    // curl -X GET "http://localhost:8108/collections/books" -H "X-TYPESENSE-API-KEY: xyz"
});


Route::get('/import-collection', function () {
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

    $books = file_get_contents(base_path("books.jsonl"));

    $response = $client->collections['books']->documents->import($books);

    dd($response);

    return 'books imported';
});

Route::get('/search-collection', function () {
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

    $results = $client->collections['books']->documents->search([
        'q' => 'Harry',
        'query_by' => 'title',
//        'sort_by' => 'ratings_count:asc'
        'sort_by' => '_text_match:desc, publication_year:desc, ratings_count:desc',
        'per_page' => 3,
    ]);

    $titles = collect($results['hits'])->map(fn($hit) => $hit['document']['title']);
    return $titles;
});
