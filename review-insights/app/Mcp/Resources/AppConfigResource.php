<?php

namespace App\Mcp\Resources;

class AppConfigResource
{
    /**
     * The resource's description.
     */
    public string $description = 'Provides application configuration information.';

    /**
     * Get the resource's URI.
     */
    public function getUri(): string
    {
        return 'app://config';
    }

    /**
     * Get the resource's MIME type.
     */
    public function getMimeType(): string
    {
        return 'application/json';
    }

    /**
     * Handle resource request.
     */
    public function handle(): array
    {
        $config = [
            'app' => [
                'name' => config('app.name'),
                'env' => config('app.env'),
                'debug' => config('app.debug'),
                'url' => config('app.url'),
                'timezone' => config('app.timezone'),
            ],
            'database' => [
                'default' => config('database.default'),
                'connections' => array_keys(config('database.connections')),
            ],
            'cache' => [
                'default' => config('cache.default'),
                'stores' => array_keys(config('cache.stores')),
            ],
            'queue' => [
                'default' => config('queue.default'),
                'connections' => array_keys(config('queue.connections')),
            ]
        ];

        return [
            'contents' => [
                [
                    'uri' => $this->getUri(),
                    'mimeType' => $this->getMimeType(),
                    'text' => json_encode($config, JSON_PRETTY_PRINT)
                ]
            ]
        ];
    }
}