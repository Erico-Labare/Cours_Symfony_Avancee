<?php

namespace App\Tests\Form;

use App\Entity\Slogan;
use App\Form\CobailType;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use Symfony\Component\Form\Test\TypeTestCase;

#[AllowMockObjectsWithoutExpectations]
class CobailTypeTest extends TypeTestCase
{
    public function testSubmitValidData(): void
    {
        $slogan = new Slogan();

        $form = $this->factory->create(CobailType::class, $slogan);

        $formData = [
            'content' => 'Vive Symfony !',
            'validate' => true,
        ];

        $form->submit($formData);

        $this->assertTrue($form->isSynchronized());
        $this->assertTrue($form->isValid());

        // Vérification du champ associé à l'entité
        $this->assertSame('Vive Symfony !', $slogan->getContent());

        // Vérification du champ non associé à l'entité
        $this->assertTrue($form->get('validate')->getData());
        $this->assertTrue($form->get('validate')->getConfig()->getMapped() === false);
    }
}
