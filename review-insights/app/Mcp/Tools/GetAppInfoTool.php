<?php

namespace App\Mcp\Tools;

use Illuminate\Http\Request;

class GetAppInfoTool
{
    /**
     * The tool's description.
     */
    protected string $description = 'Gets basic information about the Laravel application.';

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): array
    {
        $info = [
            'name' => 'Review Insights Application',
            'environment' => 'local',
            'debug' => true,
            'laravel_version' => '12.44.0',
            'php_version' => PHP_VERSION,
        ];

        return [
            'content' => [
                'type' => 'text',
                'text' => "Application Information:\n" . json_encode($info, JSON_PRETTY_PRINT)
            ]
        ];
    }

    /**
     * Get the tool's schema.
     */
    public function schema(): array
    {
        return [
            'name' => 'get-app-info',
            'description' => $this->description,
            'inputSchema' => [
                'type' => 'object',
                'properties' => new \stdClass()
            ]
        ];
    }
}