<?php

use Illuminate\Support\Facades\Route;
use Typesense\Client;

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

    $client->collections->create($bookSchema);

    return view('done');
});
