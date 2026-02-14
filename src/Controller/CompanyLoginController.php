<?php
namespace App\Controller;

use App\Entity\CompanyLogin;
use App\Form\CompanyLoginType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CompanyLoginController extends AbstractController
{
    /**
     * @Route("/company/login", name="company_login")
     */
    public function login(Request $request, EntityManagerInterface $em): Response
    {
        $companyLogin = new CompanyLogin();
        $form = $this->createForm(CompanyLoginType::class, $companyLogin);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($companyLogin);
            $em->flush();

            return $this->redirectToRoute('login_success');
        }

        return $this->render('company_login/login.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    /**
     * @Route("/company/login/success", name="login_success")
     */
    public function success(): Response
    {
        return $this->render('company_login/success.html.twig');
    }
}
