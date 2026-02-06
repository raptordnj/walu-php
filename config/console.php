<?php

declare(strict_types=1);

use Walu\Core\Console\Commands\CacheClearCommand;
use Walu\Core\Console\Commands\DbSeedCommand;
use Walu\Core\Console\Commands\MakeCommandCommand;
use Walu\Core\Console\Commands\MakeControllerCommand;
use Walu\Core\Console\Commands\MakeMigrationCommand;
use Walu\Core\Console\Commands\MakeModelCommand;
use Walu\Core\Console\Commands\MakeSeederCommand;
use Walu\Core\Console\Commands\MigrateCommand;
use Walu\Core\Console\Commands\MigrateRollbackCommand;
use Walu\Core\Console\Commands\MigrateStatusCommand;
use Walu\Core\Console\Commands\RouteListCommand;

return [
    MakeControllerCommand::class,
    MakeModelCommand::class,
    MakeMigrationCommand::class,
    MakeCommandCommand::class,
    MakeSeederCommand::class,
    MigrateCommand::class,
    MigrateRollbackCommand::class,
    MigrateStatusCommand::class,
    DbSeedCommand::class,
    CacheClearCommand::class,
    RouteListCommand::class,
];
