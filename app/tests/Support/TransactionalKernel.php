<?php

namespace App\Tests\Support;

use App\Kernel;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

final readonly class TransactionalKernel
{
    public Kernel $kernel;
    public ContainerInterface $container;
    public EntityManagerInterface $entityManager;

    public function __construct()
    {
        $this->kernel = new Kernel('test', true);

        try {
            $this->kernel->boot();
            $this->container = $this->kernel->getContainer()->get('test.service_container');
            $this->entityManager = $this->container->get(EntityManagerInterface::class);
            $this->entityManager->getConnection()->beginTransaction();
        } catch (\Throwable $error) {
            $this->kernel->shutdown();
            throw $error;
        }
    }

    public function close(): void
    {
        $connection = $this->entityManager->getConnection();
        $depth = $connection->getTransactionNestingLevel();

        try {
            while ($connection->isTransactionActive()) {
                $connection->rollBack();
            }
        } finally {
            $this->kernel->shutdown();
        }

        if (1 !== $depth) {
            throw new \LogicException(sprintf('Expected one open test transaction at teardown, found %d.', $depth));
        }
    }
}
