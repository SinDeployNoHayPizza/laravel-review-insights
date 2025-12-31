<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Simple MCP endpoint without requiring the full Laravel MCP package
// This provides basic MCP functionality for your application

Route::post('/mcp/demo', function (Request $request) {
    // Basic MCP protocol implementation
    $server = new \App\Mcp\Servers\DemoServer();
    
    $data = $request->json();
    
    // Handle different MCP methods
    switch ($data['method'] ?? '') {
        case 'initialize':
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'result' => [
                    'protocolVersion' => '2024-11-05',
                    'capabilities' => [
                        'tools' => [
                            'listChanged' => false
                        ]
                    ],
                    'serverInfo' => [
                        'name' => $server->name,
                        'version' => $server->version
                    ]
                ]
            ]);
            
        case 'tools/list':
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'result' => [
                    'tools' => $server->getTools()
                ]
            ]);
            
        case 'tools/call':
            $toolName = $data['params']['name'] ?? '';
            $arguments = $data['params']['arguments'] ?? [];
            
            $result = $server->executeTool($toolName, $arguments);
            
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'result' => $result
            ]);
            
        default:
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => $data['id'] ?? null,
                'error' => [
                    'code' => -32601,
                    'message' => 'Method not found'
                ]
            ]);
    }
})->name('mcp.demo');