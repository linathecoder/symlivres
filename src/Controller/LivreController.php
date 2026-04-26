<?php

namespace App\Controller;

use App\Entity\Livres;
use App\Repository\LivresRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LivreController extends AbstractController
{
    #[Route('/admin/livres', name: 'admin_livres')]
    public function listAll(
        LivresRepository $rep,
        PaginatorInterface $paginator,
        Request $request
    ): Response {
        $query = $rep->createQueryBuilder('l')->getQuery();

        $livres = $paginator->paginate(
            $query,
            $request->query->getInt('page', 1),
            5
        );

        return $this->render('livre/listAll.html.twig', [
            'livres' => $livres,
        ]);
    }

    #[Route('/livres/find/{id}', name: 'app_livres_find')]
    public function rechercher(Livres $livre): Response
    {
        return $this->render('livre/rechercher.html.twig', [
            'livre' => $livre,
        ]);
    }

    #[Route('/admin/livres/delete/{id}', name: 'admin_livres_delete')]
    public function supprimer(Livres $livre, EntityManagerInterface $em): Response
    {
        $em->remove($livre);
        $em->flush();

        return $this->redirectToRoute('admin_livres');
    }

    #[Route('/admin/livres/edit/{id}', name: 'admin_livres_edit')]
    public function editer(Livres $livre, EntityManagerInterface $em): Response
    {
        $livre->setPrix($livre->getPrix() + 10);
        $em->flush();

        return $this->redirectToRoute('admin_livres');
    }
}