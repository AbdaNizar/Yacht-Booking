<?php

namespace App\Controller;

use App\Entity\Review;
use App\Entity\User;
use App\Entity\Yacht;
use App\Repository\ReviewRepository;
use App\Repository\UserRepository;
use App\Repository\YachtRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;


#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminController extends AbstractController
{

    #[Route('/yachts/validate', name: 'admin_yacht_list_to_validation')]
    public function listYachtsForValidation(YachtRepository $yachtRepository): Response
    {
        $yachts = $yachtRepository->findBy(['isValidByAdmin' => false]);
        return $this->render('admin/yacht_validation.html.twig', ['yachts' => $yachts]);
    }

    #[Route('/yacht/validate/{id}', name: 'admin_yacht_validate')]
    public function validateYacht(Yacht $yacht, EntityManagerInterface $entityManager): Response
    {
        $yacht->setValidByAdmin(true);
        $entityManager->flush();

        return $this->redirectToRoute('admin_yacht_list_to_validation');
    }
    #[Route('/yacht/{id}/toggle-validation', name: 'admin_toggle_validation')]
    public function toggleValidation(Yacht $yacht, EntityManagerInterface $entityManager): Response
    {
        $yacht->setValidByAdmin(!$yacht->isValidByAdmin());
        $entityManager->flush();

        return $this->redirectToRoute('admin_yachts_list');
    }


    #[Route('/yachts', name: 'admin_yachts_list')]
    public function listAllYachts(YachtRepository $yachtRepository): Response
    {
        $yachts = $yachtRepository->findBy(['isValidByAdmin' => true]);
        return $this->render('admin/yacht_list.html.twig', [
            'yachts' => $yachts,
        ]);
    }


    #[Route('/user-management', name: 'admin_user_management')]
    public function userManagement(UserRepository $userRepository): Response
    {
        $owners = $userRepository->findByRole('ROLE_OWNER');
        $clients = $userRepository->findByRole('ROLE_CLIENT');

        return $this->render('admin/user_management.html.twig', [
            'owners' => $owners,
            'clients' => $clients,
        ]);
    }
    #[Route('/user/{id}/toggle-block', name: 'admin_toggle_block')]
    public function toggleBlock(User $user, EntityManagerInterface $entityManager): Response
    {
        $user->setBlocked(!$user->isBlocked());
        $entityManager->flush();

        return $this->redirectToRoute('admin_user_management');
    }
    #[Route('/review-management', name: 'admin_review_list')]
    public function index(ReviewRepository $reviewRepository): Response
    {
        $validReviews = $reviewRepository->findBy(['isValided' => true]);
        $nonValidReviews = $reviewRepository->findBy(['isValided' => false]);

        return $this->render('admin/admin_review_list.html.twig', [
            'validReviews' => $validReviews,
            'nonValidReviews' => $nonValidReviews,
        ]);
    }


    #[Route('/admin/review/accept/{id}', name: 'admin_review_accept')]
    public function acceptReview(Review $review, EntityManagerInterface $entityManager): RedirectResponse
    {
        $review->setValided(true);
        $entityManager->flush();

        $this->addFlash('success', 'Review has been accepted.');
        return $this->redirectToRoute('admin_review_list');
    }

    #[Route('/admin/review/reject/{id}', name: 'admin_review_reject')]
    public function rejectReview(Review $review, EntityManagerInterface $entityManager): RedirectResponse
    {
        $review->setValided(false);
        $entityManager->flush();

        $this->addFlash('error', 'Review has been rejected.');
        return $this->redirectToRoute('admin_review_list');
    }
    #[Route('/dashboard', name: 'admin_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('admin/admin_dashboard.html.twig');

    }

}