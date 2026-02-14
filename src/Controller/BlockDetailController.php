<?php

namespace App\Controller;

use App\Entity\BlockDetail;
use App\Form\BlockDetailType;
use App\Entity\DrillingDetail;
use App\Form\DrillingDetailType;
use App\Entity\BlockMetaDetail;
use App\Form\BlockMetaDetailType;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BlockDetailController extends AbstractController
{
    /**
     * @Route("/block/register", name="block_register")
     */
    public function register(Request $request, EntityManagerInterface $em): Response
    {
        $blockDetail = new BlockDetail();
        $form = $this->createForm(BlockDetailType::class, $blockDetail);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($blockDetail);
            $em->flush();

            // Redirect to view page after submission
            return $this->redirectToRoute('block_view');
        }

        return $this->render('block_detail/register.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/block/view", name="block_view")
     */
    public function viewBlockDetail(EntityManagerInterface $em): Response
    {
        $repository = $em->getRepository(BlockDetail::class);
        $allData = $repository->findAll();

        return $this->render('block_detail/view.html.twig', [
            'records' => $allData,
        ]);
    }

    /**
     * @Route("/drilling/new", name="drilling_new")
     */
    public function newDrilling(Request $request, EntityManagerInterface $em): Response
    {
        $drillingDetail = new DrillingDetail();
        $form = $this->createForm(DrillingDetailType::class, $drillingDetail);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($drillingDetail);
            $em->flush();

            return $this->redirectToRoute('drilling_view');
        }

        return $this->render('drilling_detail/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/drilling/view", name="drilling_view")
     */
    public function viewDrilling(EntityManagerInterface $em): Response
    {
        $repository = $em->getRepository(DrillingDetail::class);
        $allData = $repository->findAll();

        return $this->render('drilling_detail/view.html.twig', [
            'records' => $allData,
        ]);
    }

    /**
     * @Route("/blockmeta/new", name="blockmeta_new")
     */
    public function newBlockMeta(Request $request, EntityManagerInterface $em): Response
    {
        $blockMeta = new BlockMetaDetail();
        $form = $this->createForm(BlockMetaDetailType::class, $blockMeta);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($blockMeta);
            $em->flush();

            return $this->redirectToRoute('blockmeta_view');
        }

        return $this->render('block_meta/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/blockmeta/view", name="blockmeta_view")
     */
    public function viewBlockMeta(EntityManagerInterface $em): Response
    {
        $repository = $em->getRepository(BlockMetaDetail::class);
        $allData = $repository->findAll();

        return $this->render('block_meta/view.html.twig', [
            'records' => $allData,
        ]);
    }
}
