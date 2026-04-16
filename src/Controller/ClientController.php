<?php

namespace App\Controller;
use App\Entity\Booking;
use App\Entity\Yacht;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/client')]
#[IsGranted('ROLE_CLIENT')]
class ClientController extends AbstractController
{
    #[Route('/yacht/list', name: 'app_yacht_list_client')]
    public function listAvailableYachts(EntityManagerInterface $entityManager, Security $security): Response
    {
        $user = $security->getUser();

        $yachts = $entityManager->getRepository(Yacht::class)->findBy([
            'isPublic' => true,
            'isValidByAdmin' => true,
        ]);

        return $this->render('client/yacht_list.html.twig', [
            'yachts' => $yachts,
        ]);
    }

    #[Route('/yacht/booked', name: 'app_yacht_booked_client')]
    public function listBookedYachts(EntityManagerInterface $entityManager, Security $security): Response
    {
        $user = $security->getUser();

        $bookings = $entityManager->getRepository(Booking::class)->findBy([
            'user' => $user,
        ]);

        return $this->render('client/booked_yachts.html.twig', [
            'bookings' => $bookings,
        ]);
    }
}