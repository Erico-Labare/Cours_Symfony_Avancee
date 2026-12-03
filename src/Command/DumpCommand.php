<?php

namespace App\Command;

use App\Repository\SloganRepository;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:dump',
    description: 'Affiche les slogans disponibles',
)]
class DumpCommand
{
    public function __construct(
        private readonly SloganRepository $repository,
    ) {
    }

    public function __invoke(
        SymfonyStyle $io,
        #[Argument('Message à afficher au début de la commande')] string $message = '',
        #[Option('Donner toutes les informations sur les slogans', 'long', 'l')] bool $long = false,
    ): int {
        if ($message) {
            $io->title($message);
        }

        $slogans = $this->repository->findAll();

        if ($long) {
            $headers = ['ID', 'Contenu', 'CreatedAt'];
        } else {
            $headers = ['Contenu'];
        }
        $data = [];
        foreach ($slogans as $slogan) {
            if ($long) {
                // $io->writeln('=> ' . $slogan->getId() . ' - ' . $slogan->getContent());
                $data[] = [
                    $slogan->getId(),
                    $slogan->getContent(),
                    $slogan->getCreatedAt()->format('Y-m-d H:i:s'),
                ];
            } else {
                $data[] = [
                    $slogan->getContent(),
                ];
            }
        }

        $io->table($headers, $data);

        $io->success(count($slogans) . ' slogan(s) trouvé(s).');

        return Command::SUCCESS;
    }
}
