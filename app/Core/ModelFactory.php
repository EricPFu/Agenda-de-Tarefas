<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\Task;
use App\Models\User;
use InvalidArgumentException;
use PDO;

/**
 * Design Pattern: Factory.
 * Centraliza a criação dos Models e desacopla essa responsabilidade
 * dos Controllers.
 */
final class ModelFactory
{
    public static function create(string $model, PDO $pdo): object
    {
        return match ($model) {
            'user' => new User($pdo),
            'task' => new Task($pdo),
            default => throw new InvalidArgumentException('Model não reconhecido: ' . $model),
        };
    }
}
