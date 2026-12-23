<?php

namespace Doppar\Foyer;

use Doppar\Foyer\Console\InstallCommand;
use Phaseolies\Launchers\PackageServiceLauncher;

class FoyerLauncher extends PackageServiceLauncher
{
    /**
     * @var string
     */
    protected string $packageName = 'foyer';

    /**
     * Configure the package name.
     *
     * @return void
     */
    protected function configurePackage(): void
    {
        $this->packageName = 'foyer';
    }

    /**
     * Register the console command.
     *
     * @return void
     */
    public function launch(): void
    {
        $this->commands([
            InstallCommand::class,
        ]);
    }
}
