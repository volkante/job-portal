<?php

namespace App\Controller;

use App\Repository\JobRepository;
use App\Entity\Job;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JobController extends AbstractController
{
    #[Route('/jobs', name: 'job_list')]
    public function list(JobRepository $jobRepository): Response
    {
        // en yeni ilan en üstte
        $jobs = $jobRepository->findBy([], ['publishedAt' => 'DESC']);

        return $this->render('job/list.html.twig', [
            'jobs' => $jobs,
        ]);
    }

    #[Route('/jobs/{id}', name: 'job_detail', requirements: ['id' => '\d+'])]
    public function detail(Job $job): Response
    {
        // ParamConverter sayesinde {id} otomatik olarak Job entity'ye resolve ediliyor.
        // Eğer id yoksa otomatik 404.
        return $this->render('job/detail.html.twig', [
            'job' => $job,
        ]);
    }
}
