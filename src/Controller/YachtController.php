<?php

namespace App\Controller;

use App\Entity\Yacht;
use App\Form\YachtType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class YachtController extends AbstractController
{
    #[Route('/yacht/list', name: 'app_yacht_list')]
    public function listYachts(EntityManagerInterface $entityManager, Security $security): Response
    {
        $user = $security->getUser();
        $roles = $user->getRoles();

        dump($roles);

        if (!$user || in_array('ROLE_OWNER', $user->getRoles())) {
            $this->addFlash('danger', 'You must be an owner to view your yachts.');
            return $this->redirectToRoute('app_login');
        }

        $yachts = $entityManager->getRepository(Yacht::class)->findBy(['user' => $user]);

        return $this->render('yacht/list_yachts.html.twig', [
            'yachts' => $yachts,
        ]);
    }

    #[Route('/add-yacht', name: 'app_add_yacht')]
    public function addYacht(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($this->isGranted('OWNER')) {
            throw new AccessDeniedException('You must be an owner to add a yacht.');
        }

        $yacht = new Yacht();
        $form = $this->createForm(YachtType::class, $yacht);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user = $this->getUser();
            $yacht->setUser($user);

            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $newFilename = uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('yacht_images_directory'),
                        $newFilename
                    );
                } catch (FileException $e) {
                    $this->addFlash('danger', 'Image upload failed!');
                }

                $yacht->setImage($newFilename);
            }
            $entityManager->persist($yacht);
            $entityManager->flush();
            $this->addFlash('success', 'Yacht added successfully!');
            return $this->redirectToRoute('app_yacht_list');
        }

        return $this->render('yacht/add.html.twig', [
            'yachtForm' => $form->createView(),
            'editMode' => false,
        ]);
    }



    #[Route('/yacht/edit/{id}', name: 'app_edit_yacht')]

    public function editYacht(Yacht $yacht, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->isGranted('OWNER');
        if ($yacht->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not own this yacht.');
        }

        $form = $this->createForm(YachtType::class, $yacht);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Yacht updated successfully.');
            return $this->redirectToRoute('app_yacht_list');
        }

        return $this->render('yacht/add.html.twig', [
            'yachtForm' => $form->createView(),
            'editMode' => true,
        ]);
    }

}