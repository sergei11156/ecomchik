<?php

use App\Product\Application\ProductRepository;
use App\Tests\Support\TransactionalKernel;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

beforeScenario(function () {
    $this->database = new TransactionalKernel();
    $this->client = new KernelBrowser($this->database->kernel);
    $this->client->disableReboot();
    $this->repository = $this->database->container->get(ProductRepository::class);
});

afterScenario(function () {
    ($this->database ?? null)?->close();
});
