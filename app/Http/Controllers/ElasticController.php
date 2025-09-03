<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Elasticsearch\ClientBuilder;

class ElasticController extends Controller
{
    protected $client;

    public function __construct()
    {
        $this->client = ClientBuilder::create()
            ->setHosts(config('elasticsearch.hosts'))
            ->build();
    }

    public function createIndex()
    {
        $params = [
            'index' => 'products',
            'body' => [
                'mappings' => [
                    'properties' => [
                        'name' => ['type' => 'text'],
                        'price' => ['type' => 'float'],
                        'category' => ['type' => 'keyword'],
                    ]
                ]
            ]
        ];
        $response = $this->client->indices()->create($params);
        return response()->json($response);
    }

    public function addDocument()
    {
        $params = [
            'index' => 'products',
            'id'    => 1,
            'body'  => [
                'name' => 'Sample Product',
                'price' => 19.99,
                'category' => 'books'
            ]
        ];
        $response = $this->client->index($params);
        return response()->json($response);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', 'Sample');

        $params = [
            'index' => 'products',
            'body'  => [
                'query' => [
                    'match' => [
                        'name' => $query
                    ]
                ]
            ]
        ];

        $response = $this->client->search($params);
        return response()->json($response);
    }
}
