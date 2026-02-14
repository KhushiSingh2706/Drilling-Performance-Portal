<?php

namespace App\Controller;

use App\Entity\BlockMetaDetail;
use App\Entity\DrillingDetail;
use App\Entity\BlockDetail;
use App\Form\BlockMetaDetailType;
use App\Form\DrillingDetailType;
use App\Form\BlockDetailType;
use App\Repository\BlockMetaDetailRepository;
use App\Repository\DrillingDetailRepository;
use App\Repository\BlockDetailRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    /**
     * @Route("/dashboard", name="app_dashboard")
     */
    public function index(
        Request $request,
        EntityManagerInterface $entityManager,
        BlockMetaDetailRepository $blockMetaRepo,
        DrillingDetailRepository $drillingRepo,
        BlockDetailRepository $blockDetailRepo
    ): Response {
        // Forms
        $blockMeta = new BlockMetaDetail();
        $drilling = new DrillingDetail();
        $blockDetail = new BlockDetail();

        $blockMetaForm = $this->createForm(BlockMetaDetailType::class, $blockMeta);
        $drillingForm = $this->createForm(DrillingDetailType::class, $drilling);
        $blockDetailForm = $this->createForm(BlockDetailType::class, $blockDetail);

        $blockMetaForm->handleRequest($request);
        $drillingForm->handleRequest($request);
        $blockDetailForm->handleRequest($request);

        // Handle each form individually
        if ($blockMetaForm->isSubmitted() && $blockMetaForm->isValid()) {
            $entityManager->persist($blockMeta);
            $entityManager->flush();
            $this->addFlash('success', 'Block Meta Detail saved!');
            return $this->redirectToRoute('app_dashboard');
        }

        if ($drillingForm->isSubmitted() && $drillingForm->isValid()) {
            $entityManager->persist($drilling);
            $entityManager->flush();
            $this->addFlash('success', 'Drilling Detail saved!');
            return $this->redirectToRoute('app_dashboard');
        }

        if ($blockDetailForm->isSubmitted() && $blockDetailForm->isValid()) {
            $entityManager->persist($blockDetail);
            $entityManager->flush();
            $this->addFlash('success', 'Block Detail saved!');
            return $this->redirectToRoute('app_dashboard');
        }

        // Data for chart
        $blockMetaDetails = $blockMetaRepo->findAll();
        $drillingDetails = $drillingRepo->findAll();
        $blockDetails = $blockDetailRepo->findAll();

        $states = [];
        foreach ($blockMetaDetails as $block) {
            $state = $block->getState();
            $states[$state] = ($states[$state] ?? 0) + 1;
        }

        return $this->render('dashboard/index.html.twig', [
            'blockMetaDetails' => $blockMetaDetails,
            'drillingDetails' => $drillingDetails,
            'blockDetails' => $blockDetails,
            'blockNames' => array_keys($states),
            'blockCounts' => array_values($states),

            // Add form views
            'blockMetaForm' => $blockMetaForm->createView(),
            'drillingForm' => $drillingForm->createView(),
            'blockDetailForm' => $blockDetailForm->createView(),
        ]);
    }
}
