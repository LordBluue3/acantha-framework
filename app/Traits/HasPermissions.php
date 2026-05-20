<?php

declare(strict_types=1);

namespace App\Traits;

use Discord\Parts\Channel\Message;

/**
 * HasPermissions Trait
 * 
 * This trait provides methods to check user permissions and roles.
 * Permissions are useful for restricting commands to specific users or roles.
 */
trait HasPermissions
{
    protected function isAdmin(Message $message): bool
    {
        if (!$message->member) {
            return false;
        }

        $permissions = $message->member->permissions;
        return $permissions->administrator ?? false;
    }

    protected function hasRole(Message $message, string $roleName): bool
    {
        if (!$message->member || !$message->member->roles) {
            return false;
        }

        foreach ($message->member->roles as $role) {
            if (strtolower($role->name) === strtolower($roleName)) {
                return true;
            }
        }

        return false;
    }

    protected function requireAdmin(Message $message): bool
    {
        if (!$this->isAdmin($message)) {
            $message->channel->sendMessage('Você precisa ser administrador para usar este comando.');
            return false;
        }

        return true;
    }

    protected function requireRole(Message $message, string $roleName): bool
    {
        if (!$this->hasRole($message, $roleName)) {
            $message->channel->sendMessage("Você precisa ter o cargo '{$roleName}' para usar este comando.");
            return false;
        }

        return true;
    }
}
