<?php

namespace App\Controller\Api;

use App\Entity\DeliveryBoy;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use App\Entity\User;

class DeliveryBoyController extends AbstractController
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    #[Route('/api/delivery/profile', name: 'api_delivery_profile', methods: ['GET'])]
    #[IsGranted('ROLE_DELIVERY_BOY')]
    public function getProfile(): JsonResponse
    {
        /** * @var User $user */
        $user = $this->getUser();

        $deliveryBoy = $this->entityManager->getRepository(DeliveryBoy::class)->find($user->getId());

        return $this->json([
            'id' => $user->getId(),
            'first_name' => $deliveryBoy->getFirstName(),
            'last_name' => $deliveryBoy->getLastName(),
            'email' => $user->getEmail(),
            'phone' => $deliveryBoy->getPhone(),
            'status' => $deliveryBoy->getStatus(),
        ]);
    }
}
