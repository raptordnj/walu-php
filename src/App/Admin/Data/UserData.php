<?php

declare(strict_types=1);

namespace App\Admin\Data;

use App\Models\User;
use Spatie\LaravelData\Data;

final class UserData extends Data
{
    /**
     * @param array<int, string> $roles
     * @param array<int, string> $permissions
     */
    public function __construct(
        public int|string $id,
        public string $name,
        public string $email,
        public array $roles = [],
        public array $permissions = [],
    ) {
    }

    public static function fromModel(User $user): self
    {
        $roles = $user->roles()->pluck('slug')->all();
        $permissions = $user->allPermissions();

        return new self(
            $user->getKey(),
            (string) $user->getAttribute('name'),
            (string) $user->getAttribute('email'),
            $roles,
            $permissions
        );
    }
}
