<?php

declare(strict_types=1);

namespace Walu\Core\Console\Commands;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Walu\Core\Cache\CacheManager;
use Walu\Core\Container;

final class CacheClearCommand extends Command
{
    public function __construct(private Container $container)
    {
        parent::__construct('cache:clear');
    }

    #[\Override]
    protected function configure(): void
    {
        $this
            ->setDescription('Clear the application cache')
            ->addOption('store', null, InputOption::VALUE_OPTIONAL, 'Cache store name');
    }

    #[\Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $store = $input->getOption('store');
        $cache = $this->container->make(CacheManager::class);
        $cache->store($store ?: null)->clear();

        $io->success('Cache cleared.');
        return Command::SUCCESS;
    }
}
