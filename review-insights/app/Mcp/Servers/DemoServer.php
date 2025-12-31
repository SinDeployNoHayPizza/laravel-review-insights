<?php

namespace App\Mcp\Servers;

use App\Mcp\Tools\GetAppInfoTool;
use App\Mcp\Tools\ListRoutesTool;

class DemoServer
{
    /**
     * The MCP server's name.
     */
    public string $name = 'Demo Server';

    /**
     * The MCP server's version.
     */
    public string $version = '1.0.0';

    /**
     * The MCP server's instructions for the LLM.
     */
    public string $instructions = 'This is a demo server that provides basic information about the Laravel application.';

    /**
     * The tools registered with this MCP server.
     */
    public array $tools = [
        GetAppInfoTool::class,
        ListRoutesTool::class,
    ];

    /**
     * Get available tools.
     */
    public function getTools(): array
    {
        return array_map(function ($toolClass) {
            $tool = new $toolClass();
            return $tool->schema();
        }, $this->tools);
    }

    /**
     * Execute a tool.
     */
    public function executeTool(string $toolName, array $arguments = []): array
    {
        foreach ($this->tools as $toolClass) {
            $tool = new $toolClass();
            $schema = $tool->schema();
            
            if ($schema['name'] === $toolName) {
                // Create a mock request with the arguments
                $request = new \Illuminate\Http\Request();
                $request->merge($arguments);
                return $tool->handle($request);
            }
        }

        return [
            'error' => [
                'code' => -32601,
                'message' => "Tool '{$toolName}' not found"
            ]
        ];
    }
}