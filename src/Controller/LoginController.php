<?php
// src/Controller/LoginController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LoginController extends AbstractController
{
    /**
     * @Route("/login", name="app_login")
     */
    public function login(Request $request): Response
    {
        $error = null;
        $inputUserType = '';
        $inputUsername = '';

        if ($request->isMethod('POST')) {
            $inputUserType = $request->request->get('usertype');
            $inputUsername = $request->request->get('username');
            $inputPassword = $request->request->get('password');

            // Hardcoded users grouped by usertype and username
            $users = [
                'CMPDI' => [
                    'cmpdiuser1' => 'password1',
                    'cmpdiuser2' => 'password2',
                ],
                'NECL' => [
                    'necluser1' => 'password3',
                ],
                'GSI' => [
                    'gsiuser1' => 'password4',
                ],
                'NLCIL' => [
                    'nlciluser1' => 'password5',
                ],
                'SCCL' => [
                    'sccluser1' => 'password6',
                ],
            ];

            if (
                isset($users[$inputUserType]) &&
                isset($users[$inputUserType][$inputUsername]) &&
                $users[$inputUserType][$inputUsername] === $inputPassword
            ) {
                // Login success, redirect to dashboard
                return $this->redirectToRoute('dashboard', [
                    'usertype' => $inputUserType,
                    'username' => $inputUsername,
                ]);
            } else {
                $error = 'Invalid credentials. Please try again.';
            }
        }

        return $this->render('login/login.html.twig', [
            'error' => $error,
            'usertype' => $inputUserType,
            'username' => $inputUsername,
        ]);
    }

    /**
     * @Route("/dashboard", name="dashboard")
     */
    public function dashboard(Request $request): Response
    {
        $usertype = $request->query->get('usertype', 'Guest');
        $username = $request->query->get('username', 'Guest');

        return $this->render('dashboard/index.html.twig', [
            'usertype' => $usertype,
            'username' => $username,
        ]);
    }
}