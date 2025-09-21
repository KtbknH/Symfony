<?php

namespace App\Controller;

use App\Repository\CommentaireRepository;
use App\Repository\EtablissementRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Commentaire;
use App\Form\CommentaireType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;


final class CommentaireController extends AbstractController
{
    #[Route('etablissements/{id}/commentaires', name: 'show_commentaires')]
    public function index(EtablissementRepository $etablissementRepository, CommentaireRepository $commentaireRepository, int $id): Response
    {
        $etablissement = $etablissementRepository->find($id);
        $commentaires = $commentaireRepository->findBy(['etablissement' => $id]);
        return $this->render('commentaire/index.html.twig', [
            'etablissement' => $etablissement,
            'commentaires' => $commentaires,
        ]);
    }


    #[Route('etablissements/{id}/commentaires/new', name: 'commentaire_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager,EtablissementRepository $etablissementRepository, int $id): Response
    {
        $commentaire = new Commentaire();
        $etablissement = $etablissementRepository->find($id);
        $commentaire->setEtablissement($etablissement);
        $form = $this->createForm(CommentaireType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($commentaire);
            $entityManager->flush();

            return $this->redirectToRoute('show_commentaires', ['id'=>$id]); // Redirection vers la liste des commentaires
        }

        return $this->render('commentaire/new.html.twig', [
            'form' => $form, 'id' => $id,
        ]);
    }

    #[Route('etablissements/{etablissement_id}/commentaires/{id}/edit', name: 'commentaire_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, EntityManagerInterface $entityManager, Commentaire $commentaire, int $etablissement_id): Response
    {
        $form = $this->createForm(CommentaireType::class, $commentaire);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush(); // Pas besoin de persist() car c'est une modification
            $this->addFlash('success', 'Commentaire modifié avec succès !');

            return $this->redirectToRoute('show_commentaires', ['id' => $etablissement_id]); // Redirection vers la liste des commentaires
        }

        return $this->render('commentaire/edit.html.twig', [
            'form' => $form,
            'id' => $etablissement_id,
        ]);
    }

    #[Route('etablissements/{etablissement_id}/commentaires/{id}/delete', name: 'commentaire_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $entityManager, Commentaire $commentaire, int $etablissement_id): Response
    {
        if ($this->isCsrfTokenValid('delete'.$commentaire->getId(), $request->request->get('_token'))) {
            $entityManager->remove($commentaire);
            $entityManager->flush();
            $this->addFlash('success', 'Commentaire supprimé avec succès !');
        }

        return $this->redirectToRoute('show_commentaires', ['id' => $etablissement_id]);
    }

    #[Route('etablissements/{etablissement_id}/commentaires/{id}/remove', name: 'commentaire_remove', methods: ['GET'])]
public function remove(CommentaireRepository $commentaireRepository, int $etablissement_id, int $id): Response
{
    $commentaire = $commentaireRepository->find($id);

    if (!$commentaire) {
        throw $this->createNotFoundException('Commentaire non trouvé.');
    }

    return $this->render('commentaire/remove.html.twig', [
        'commentaire' => $commentaire,
        'etablissement_id' => $etablissement_id,
    ]);
}



}