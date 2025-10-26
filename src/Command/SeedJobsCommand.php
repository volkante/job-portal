<?php

namespace App\Command;

use App\Entity\Job;
use Doctrine\ORM\EntityManagerInterface;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

/* use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Style\SymfonyStyle; */

#[AsCommand(
    name: 'app:seed-jobs',
    description: 'Insert some demo job listings into the database',
)]

class SeedJobsCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em
    )
    {
        parent::__construct();
    }



    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        // örnek ilan 1
        $job1 = (new Job())
            ->setTitle('Werkstudent:in Entwickler:in (PHP/Typo3)')
            ->setCompany('Walkie GmbH & Co. KG')
            ->setLocation('München – Remote möglich')
            ->setEmploymentType('Werkstudent')
            ->setDescription(
                "Du unterstützt uns bei der Weiterentwicklung von Jobportalen, CMS-Systemen und weiteren Webanwendungen. ".
                "Typische Aufgaben: neue Features umsetzen, externe Services anbinden, Frontend- und Backend-Anpassungen."
            )
            ->setContactEmail('info@walkie-it.de')
            ->setPublishedAt(new \DateTimeImmutable('2025-10-20'));

        // örnek ilan 2
        $job2 = (new Job())
            ->setTitle('Symfony Backend Developer (m/w/d)')
            ->setCompany('Walkie-IT GmbH & Co. KG')
            ->setLocation('Remote (DE)')
            ->setEmploymentType('Teilzeit')
            ->setDescription(
                "Baue und erweitere interne APIs (Symfony), arbeite mit Doctrine und kümmere dich um Performance & Sicherheit."
            )
            ->setContactEmail('jobs@walkie-it.de')
            ->setPublishedAt(new \DateTimeImmutable('2025-10-22'));

        $this->em->persist($job1);
        $this->em->persist($job2);
        $this->em->flush();

        $output->writeln('<info>Seed data inserted ✔</info>');
        return Command::SUCCESS;
    }
}
