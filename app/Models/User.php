<?php

declare(strict_types=1);

namespace App\Models;

use Core\Models\Model;
use Core\Attributes\Table;
use Core\Attributes\Column;

/**
 * Example Model
 * 
 * This is an example model showing how to interact with database tables.
 * Models are useful for managing database records with type-safe properties.
 * 
 * php acantha make:model YourModelName
 */
#[Table('users')]
final class User extends Model
{
    #[Column(primaryKey: true, autoIncrement: true)]
    public int $id;

    #[Column(name: 'discord_id')]
    public string $discordId;

    #[Column]
    public string $username;

    #[Column(name: 'created_at')]
    public ?string $createdAt = null;

    #[Column(name: 'last_seen_at', nullable: true)]
    public ?string $lastSeenAt = null;
}
