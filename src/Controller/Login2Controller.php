<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Encoder\UserPasswordEncoderInterface;

class Login2Controller extends AbstractController
{
    private $entityManager;
    public function __construct(EntityManagerInterface $entityManager) { $this->entityManager = $entityManager; }

    /**
     * @Route("/login2", name="app_login2")
     */
    public function login(Request $request, UserPasswordEncoderInterface $passwordEncoder): Response
    {
        if ($request->isMethod('POST')) {
            $username = $request->request->get('username');   // make sure your form uses name="username"
            $plainPassword = $request->request->get('password'); // and name="password"

            $user = $this->entityManager->getRepository(User::class)->findOneBy(['username' => $username]);

            if (!$user) {
                $this->addFlash('error', 'Invalid username or password.');
            } else {
                if ($passwordEncoder->isPasswordValid($user, $plainPassword)) {
                    $request->getSession()->set('user_id', $user->getId());

                    return $this->render('login2/success.html.twig', ['user' => $user]);
                } else {
                    $this->addFlash('error', 'Invalid username or password.');
                }
            }
        }

        return $this->render('login2/login.html.twig');
    }

    /**
     * @Route("/logout2", name="app_logout2")
     */
    public function logout() { throw new \Exception('Intercepted by firewall'); }
}
