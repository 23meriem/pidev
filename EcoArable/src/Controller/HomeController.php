<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\RequestStack;

class HomeController extends AbstractController
{
    private $requestStack;

    public function __construct(RequestStack $requestStack)
    {
        $this->requestStack = $requestStack;
    }

    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'stats' => [
                'farmers' => rand(80, 100),
                'clients' => rand(110, 130),
                'assistants' => rand(40, 60),
                'tutorials' => rand(230, 250),
            ]
        ]);
    }

    #[Route('/switch-locale/{locale}', name: 'app_switch_locale')]
    public function switchLocale(string $locale, Request $request): Response
    {
        $this->requestStack->getSession()->set('_locale', $locale);

        $referer = $request->headers->get('referer');
        if ($referer) {
            return $this->redirect($referer);
        }

        return $this->redirectToRoute('app_home');
    }
}