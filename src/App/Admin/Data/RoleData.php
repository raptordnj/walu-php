<?php

declare(strict_types=1);

namespace App\Admin\Data;

use App\Models\Role;
use Spatie\LaravelData\Data;

final class RoleData extends Data
{
    /**
     * @param array<int, string> $permissions
     */
    public function __construct(
        public int|string $id,
        public string $name,
        public string $slug,
        public string $guard,
        public array $permissions = [],
        public ?string $description = null,
    ) {
    }

    public static function fromModel(Role $role): self
    {
        $permissions = $role->permissions()->pluck('slug')->all();

        return new self(
            $role->getKey(),
            (string) $role->getAttribute('name'),
            (string) $role->getAttribute('slug'),
            (string) $role->getAttribute('guard_name'),
            $permissions,
            $role->getAttribute('description') !== null ? (string) $role->getAttribute('description') : null
        );
    }
}
