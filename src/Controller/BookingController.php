<?php

namespace App\Controller;

use App\Entity\Booking;
use App\Entity\Yacht;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/booking')]
final class BookingController extends AbstractController
{

    #[Route('/yacht/{id}', name: 'app_yacht_booking')]
    public function bookYacht(Request $request, Yacht $yacht, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createFormBuilder()
            ->add('start_date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Start Date',
            ])
            ->add('end_date', DateType::class, [
                'widget' => 'single_text',
                'label' => 'End Date',
            ])
            ->add('submit', SubmitType::class, ['label' => 'Check Availability'])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            $startDate = $data['start_date'];
            $endDate = $data['end_date'];

            $existingBookings = $entityManager->getRepository(Booking::class)->findByYachtAndDateRange($yacht, $startDate, $endDate);

            if (!empty($existingBookings)) {
                $this->addFlash('danger', 'This yacht is not available for the selected dates.');
            } else {
                $booking = new Booking();
                $days = $startDate->diff($endDate)->days + 1;
                $dailyRate = $yacht->getPricePerDay();
                $totalPrice = $days * $dailyRate;
                $booking->setTotalPrice($totalPrice);

                $booking->setYacht($yacht);
                $booking->setStartDate($startDate);
                $booking->setEndDate($endDate);
                $booking->setUser($this->getUser());

                $entityManager->persist($booking);
                $entityManager->flush();

                $this->addFlash('success', 'Yacht booked successfully!');
                return $this->redirectToRoute('app_yacht_list_client');
            }
        }

        return $this->render('booking/booking.html.twig', [
            'yacht' => $yacht,
            'bookingForm' => $form->createView(),
        ]);
    }

}
