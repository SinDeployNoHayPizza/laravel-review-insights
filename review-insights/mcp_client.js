#!/usr/bin/env node

const http = require('http');
const readline = require('readline');

// Configuración del servidor MCP
const MCP_SERVER_URL = 'http://localhost:8001/api/v1/mcp/demo';

// Cliente MCP simple
class MCPClient {
    constructor(url) {
        this.url = url;
        this.requestId = 1;
    }

    async sendRequest(method, params = {}) {
        return new Promise((resolve, reject) => {
            const data = {
                jsonrpc: '2.0',
                id: this.requestId++,
                method,
                params
            };

            const postData = JSON.stringify(data);
            
            const options = {
                hostname: 'localhost',
                port: 8001,
                path: '/api/v1/mcp/demo',
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Content-Length': Buffer.byteLength(postData)
                }
            };

            const req = http.request(options, (res) => {
                let responseData = '';
                
                res.on('data', (chunk) => {
                    responseData += chunk;
                });
                
                res.on('end', () => {
                    try {
                        const response = JSON.parse(responseData);
                        if (response.error) {
                            reject(new Error(`MCP Error: ${response.error.message}`));
                        } else {
                            resolve(response);
                        }
                    } catch (error) {
                        reject(error);
                    }
                });
            });

            req.on('error', (error) => {
                reject(error);
            });

            req.write(postData);
            req.end();
        });
    }

    async initialize() {
        console.log('🚀 Inicializando conexión con servidor MCP...');
        const response = await this.sendRequest('initialize', {
            clientInfo: {
                name: 'Node.js MCP Client',
                version: '1.0.0'
            }
        });
        
        console.log('✅ Conexión establecida:');
        console.log(`   Servidor: ${response.result.serverInfo.name}`);
        console.log(`   Versión: ${response.result.serverInfo.version}`);
        console.log(`   Protocolo: ${response.result.protocolVersion}`);
        return response;
    }

    async listTools() {
        console.log('🔧 Obteniendo lista de herramientas...');
        const response = await this.sendRequest('tools/list');
        
        console.log('✅ Herramientas disponibles:');
        response.result.tools.forEach(tool => {
            console.log(`   • ${tool.name}: ${tool.description}`);
        });
        
        return response.result.tools;
    }

    async callTool(toolName, args = {}) {
        console.log(`⚡ Ejecutando herramienta: ${toolName}`);
        if (Object.keys(args).length > 0) {
            console.log(`   Argumentos: ${JSON.stringify(args)}`);
        }
        
        const response = await this.sendRequest('tools/call', {
            name: toolName,
            arguments: args
        });
        
        if (response.result && response.result.content) {
            console.log('✅ Resultado:');
            console.log(response.result.content.text || response.result.content);
        }
        
        return response.result;
    }

    async interactiveMode() {
        console.log('\n🎯 Modo Interactivo MCP Client');
        console.log('Comandos disponibles:');
        console.log('  tools    - Listar herramientas');
        console.log('  app-info - Obtener información de la aplicación');
        console.log('  routes    - Listar rutas');
        console.log('  test     - Ejecutar prueba completa');
        console.log('  exit      - Salir\n');

        const rl = readline.createInterface({
            input: process.stdin,
            output: process.stdout
        });

        const prompt = () => {
            rl.question('mcp> ', async (input) => {
                input = input.trim();
                
                switch (input) {
                    case 'tools':
                        await this.listTools();
                        break;
                    case 'app-info':
                        await this.callTool('get-app-info');
                        break;
                    case 'routes':
                        await this.callTool('list-routes');
                        break;
                    case 'test':
                        await this.runTest();
                        break;
                    case 'exit':
                        console.log('👋 Saliendo...');
                        rl.close();
                        process.exit(0);
                        break;
                    default:
                        console.log('❌ Comando no reconocido. Usar: tools, app-info, routes, test, exit');
                }
                
                if (input !== 'exit') {
                    prompt();
                }
            });
        };

        await this.listTools();
        prompt();
    }

    async runTest() {
        console.log('🧪 Ejecutando prueba completa del servidor MCP...');
        
        try {
            await this.initialize();
            const tools = await this.listTools();
            
            console.log('\n🔨 Probando herramienta get-app-info...');
            await this.callTool('get-app-info');
            
            console.log('\n🛣 Probando herramienta list-routes...');
            await this.callTool('list-routes');
            
            console.log('\n✅ Prueba completada exitosamente!');
        } catch (error) {
            console.error('❌ Error en la prueba:', error.message);
        }
    }
}

// Función principal
async function main() {
    console.log('🌐 Cliente MCP para Laravel Review Insights');
    console.log('Conectando a:', MCP_SERVER_URL);
    console.log('');

    const client = new MCPClient(MCP_SERVER_URL);

    if (process.argv.includes('--test')) {
        await client.runTest();
    } else {
        await client.interactiveMode();
    }
}

// Manejar errores no capturados
process.on('unhandledRejection', (reason, promise) => {
    console.error('❌ Error no manejado:', reason);
});

process.on('uncaughtException', (error) => {
    console.error('❌ Excepción no capturada:', error);
});

main().catch(error => {
    console.error('❌ Error al iniciar el cliente:', error);
});