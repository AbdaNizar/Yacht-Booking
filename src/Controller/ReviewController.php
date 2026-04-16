<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Entity\Review;
use App\Form\ReviewType;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/review')]
final class ReviewController extends AbstractController
{
    #[Route('/{bookingId}', name: 'app_add_review')]
    public function addReview(int $bookingId, EntityManagerInterface $entityManager, Request $request): Response
    {
        $user = $this->getUser();

        $booking = $entityManager->getRepository(Booking::class)->find($bookingId);
        if (!$booking || $booking->getUser() !== $user || $booking->getEndDate() > new \DateTime()) {
            $this->addFlash('danger', 'You cannot add a review for this booking.');
            return $this->redirectToRoute('app_yacht_list_client');
        }

        $review = new Review();
        $form = $this->createForm(ReviewType::class, $review);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $review->setBooking($booking);
            $review->setYacht($booking->getYacht());
            $review->setUser($user);

            $entityManager->persist($review);
            $entityManager->flush();

            $this->addFlash('success', 'Your review has been submitted successfully!');

            return $this->redirectToRoute('app_yacht_booked_client');
        }

        return $this->render('review/new.html.twig', [
            'form' => $form->createView(),
            'booking' => $booking,
        ]);
    }

    #[Route('/edit/{id}', name: 'app_edit_review')]
    public function editReview(Review $review, Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        if ($review->getBooking()->getUser() !== $user) {
            throw $this->createAccessDeniedException('You are not allowed to edit this review.');
        }

        $form = $this->createForm(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Review updated successfully.');

            return $this->redirectToRoute('app_yacht_booked_client');
        }

        return $this->render('review/new.html.twig', [
            'form' => $form->createView(),
            'booking' => $review->getBooking(),
        ]);
    }





}
