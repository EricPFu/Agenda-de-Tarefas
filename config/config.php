<?php
declare(strict_types=1);

/*
 * Configuração local de desenvolvimento.
 * Em produção, use variáveis de ambiente e nunca publique credenciais.
 */
return [
    'database' => [
        'host' => '127.0.0.1',
        'port' => '3306',
        'name' => 'taskmanager',
        'user' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ],
];
