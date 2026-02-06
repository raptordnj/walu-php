<?php

declare(strict_types=1);

namespace App\Admin\Data;

use App\Models\Permission;
use Spatie\LaravelData\Data;

final class PermissionData extends Data
{
    public function __construct(
        public int|string $id,
        public string $name,
        public string $slug,
        public string $guard,
        public ?string $description = null,
    ) {
    }

    public static function fromModel(Permission $permission): self
    {
        return new self(
            $permission->getKey(),
            (string) $permission->getAttribute('name'),
            (string) $permission->getAttribute('slug'),
            (string) $permission->getAttribute('guard_name'),
            $permission->getAttribute('description') !== null ? (string) $permission->getAttribute('description') : null
        );
    }
}
