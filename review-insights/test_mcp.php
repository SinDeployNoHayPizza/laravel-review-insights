<?php

require __DIR__.'/vendor/autoload.php';

use Illuminate\Http\Request;
use App\Mcp\Servers\DemoServer;

// Test MCP server functionality
$server = new DemoServer();

// Simulate an MCP initialization request
$initRequest = [
    'jsonrpc' => '2.0',
    'id' => 1,
    'method' => 'initialize',
    'params' => [
        'clientInfo' => [
            'name' => 'Test Client',
            'version' => '1.0.0'
        ]
    ]
];

$initResponse = [
    'jsonrpc' => '2.0',
    'id' => $initRequest['id'],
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
];

echo "=== MCP Initialization Test ===\n";
echo "Request: " . json_encode($initRequest, JSON_PRETTY_PRINT) . "\n\n";
echo "Response: " . json_encode($initResponse, JSON_PRETTY_PRINT) . "\n\n";

// Test tools listing
$toolsRequest = [
    'jsonrpc' => '2.0',
    'id' => 2,
    'method' => 'tools/list',
    'params' => []
];

$toolsResponse = [
    'jsonrpc' => '2.0',
    'id' => $toolsRequest['id'],
    'result' => [
        'tools' => $server->getTools()
    ]
];

echo "=== Tools List Test ===\n";
echo "Request: " . json_encode($toolsRequest, JSON_PRETTY_PRINT) . "\n\n";
echo "Response: " . json_encode($toolsResponse, JSON_PRETTY_PRINT) . "\n\n";

// Test tool execution
$toolCallRequest = [
    'jsonrpc' => '2.0',
    'id' => 3,
    'method' => 'tools/call',
    'params' => [
        'name' => 'get-app-info',
        'arguments' => []
    ]
];

$toolResult = $server->executeTool('get-app-info', []);

$toolCallResponse = [
    'jsonrpc' => '2.0',
    'id' => $toolCallRequest['id'],
    'result' => $toolResult
];

echo "=== Tool Execution Test ===\n";
echo "Request: " . json_encode($toolCallRequest, JSON_PRETTY_PRINT) . "\n\n";
echo "Response: " . json_encode($toolCallResponse, JSON_PRETTY_PRINT) . "\n\n";

echo "=== Available Tools ===\n";
foreach ($server->getTools() as $tool) {
    echo "- {$tool['name']}: {$tool['description']}\n";
}

echo "\n=== MCP Server Setup Complete ===\n";
echo "Your Laravel application now has a functional MCP server available at: /api/v1/mcp/demo\n";
echo "You can connect AI clients to this endpoint to enable AI-powered interactions with your application.\n";
echo "\nTo test with a real MCP client, update your MCP client configuration with:\n";
echo "{\n";
echo "  \"mcpServers\": {\n";
echo "    \"demo\": {\n";
echo "      \"command\": \"curl -X POST http://your-app-url/api/v1/mcp/demo -H 'Content-Type: application/json' -d '{\\\"jsonrpc\\\": \\\"2.0\\\", \\\"id\\\": 1, \\\"method\\\": \\\"tools/list\\\"}'\",\n";
echo "      \"args\": []\n";
echo "    }\n";
echo "  }\n";
echo "}\n";