<?php

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Tester\ApplicationTester;

when('the demo fixtures are loaded twice in append mode', function () {
    $application = new Application($this->kernel);
    $application->setAutoExit(false);
    $tester = new ApplicationTester($application);
    $arguments = ['command' => 'doctrine:fixtures:load', '--append' => true, '--no-interaction' => true];

    $tester->run($arguments);
    $tester->assertCommandIsSuccessful();
    $tester->run($arguments);
    $tester->assertCommandIsSuccessful();
});
