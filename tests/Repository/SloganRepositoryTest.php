<?php

namespace App\Tests\Repository;

use App\Entity\Slogan;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class SloganRepositoryTest extends KernelTestCase
{
    protected function setUp(): void
    {
        self::bootKernel();

        $entityManager = static::getContainer()->get('doctrine')->getManager();
        $entityManager->getConfiguration()->setUseSchemaEditorApi(true);
        $schemaTool = new SchemaTool($entityManager);
        $schemaTool->createSchema($entityManager->getMetadataFactory()->getAllMetadata());
    }

    protected function tearDown(): void
    {
        $entityManager = static::getContainer()->get('doctrine')->getManager();
        $schemaTool = new SchemaTool($entityManager);
        $schemaTool->dropSchema($entityManager->getMetadataFactory()->getAllMetadata());

        parent::tearDown();
    }

    public function testFindAllReturnsSlogans(): void
    {
        $entityManager = static::getContainer()->get('doctrine')->getManager();

        $slogan = new Slogan();
        $slogan->setContent('Slogan de test PHPUnit');

        $entityManager->persist($slogan);
        $entityManager->flush();

        $repository = $entityManager->getRepository(Slogan::class);

        $slogans = $repository->findAll();

        $this->assertNotEmpty($slogans);

        $found = false;

        foreach ($slogans as $result) {
            if ($result->getContent() === 'Slogan de test PHPUnit') {
                $found = true;
                break;
            }
        }

        $this->assertTrue($found);
    }
}
