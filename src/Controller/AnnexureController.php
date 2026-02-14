<?php

namespace App\Controller;

use App\Entity\BlockMetaDetail;
use App\Entity\DrillingDetail;
use App\Entity\BlockDetail;
use App\Form\BlockMetaDetailType;
use App\Form\DrillingDetailType;
use App\Form\BlockDetailType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route("/form")
 */
class AnnexureController extends AbstractController
{
    /**
     * @Route("/block-meta", name="form_block_meta")
     */
    public function blockMetaForm(Request $request, EntityManagerInterface $em): Response
    {
        $blockMeta = new BlockMetaDetail();
        $form = $this->createForm(BlockMetaDetailType::class, $blockMeta);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($blockMeta);
            $em->flush();
            $this->addFlash('success', 'Block Meta Detail submitted!');
            return $this->redirectToRoute('form_block_meta');
        }

        return $this->render('forms/block_meta_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/drilling", name="form_drilling")
     */
    public function drillingForm(Request $request, EntityManagerInterface $em): Response
    {
        $drillingDetail = new DrillingDetail();
        $form = $this->createForm(DrillingDetailType::class, $drillingDetail);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($drillingDetail);
            $em->flush();
            $this->addFlash('success', 'Drilling Detail submitted!');
            return $this->redirectToRoute('form_drilling');
        }

        return $this->render('forms/drilling_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/block-detail", name="form_block_detail")
     */
    public function blockDetailForm(Request $request, EntityManagerInterface $em): Response
    {
        $blockDetail = new BlockDetail();
        $form = $this->createForm(BlockDetailType::class, $blockDetail);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($blockDetail);
            $em->flush();
            $this->addFlash('success', 'Block Detail submitted!');
            return $this->redirectToRoute('form_block_detail');
        }

        return $this->render('forms/block_detail_form.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
