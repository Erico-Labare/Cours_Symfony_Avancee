<?php

namespace App\EventListener;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use Doctrine\ORM\Events;

#[AsDoctrineListener(Events::postUpdate)]
class DoctrineListener
{
    public function PostUpdate(PostUpdateEventArgs $eventArgs): void
    {
        $type = get_class($eventArgs->getObject());
        dd($type);
    }
}
