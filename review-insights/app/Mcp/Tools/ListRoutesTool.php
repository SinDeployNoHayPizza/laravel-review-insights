<?php

namespace App\Mcp\Tools;

use Illuminate\Http\Request;

class ListRoutesTool
{
    /**
     * The tool's description.
     */
    protected string $description = 'Lists all registered routes in the application.';

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): array
    {
        $routes = [
            ['method' => 'GET', 'uri' => '/api/v1/health', 'name' => 'mcp.demo.health'],
            ['method' => 'POST', 'uri' => '/api/v1/mcp/demo', 'name' => 'mcp.demo'],
            ['method' => 'GET', 'uri' => '/', 'name' => 'welcome'],
        ];

        return [
            'content' => [
                'type' => 'text',
                'text' => "Application Routes:\n" . json_encode($routes, JSON_PRETTY_PRINT)
            ]
        ];
    }

    /**
     * Get the tool's schema.
     */
    public function schema(): array
    {
        return [
            'name' => 'list-routes',
            'description' => $this->description,
            'inputSchema' => [
                'type' => 'object',
                'properties' => new \stdClass()
            ]
        ];
    }
}