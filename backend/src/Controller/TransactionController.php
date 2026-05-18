<?php

namespace App\Controller;

use App\Entity\Transaction;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/transactions')]
class TransactionController extends AbstractController
{
    private function serialize(Transaction $t): array
    {
        return [
            'id' => $t->getId(),
            'label' => $t->getLabel(),
            'amount' => (float) $t->getAmount(),
            'category' => $t->getCategory(),
            'type' => $t->getType(),
            'date' => $t->getDate()->format('Y-m-d'),
        ];
    }

    // GET /api/transactions
    #[Route('', name: 'transactions_list', methods: ['GET'])]
    public function index(EntityManagerInterface $em, Request $request): JsonResponse
    {
        $user = $this->getUser();
        $repo = $em->getRepository(Transaction::class);

        $criteria = ['user' => $user];
        $category = $request->query->get('category');
        $type = $request->query->get('type');

        if ($category) $criteria['category'] = $category;
        if ($type) $criteria['type'] = $type;

        $transactions = $repo->findBy($criteria, ['date' => 'DESC']);

        return $this->json(array_map([$this, 'serialize'], $transactions));
    }

    // POST /api/transactions
    #[Route('', name: 'transactions_create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['label'], $data['amount'], $data['category'], $data['type'])) {
            return $this->json(['message' => 'Missing required fields'], 400);
        }

        if (!in_array($data['category'], Transaction::CATEGORIES)) {
            return $this->json(['message' => 'Invalid category'], 400);
        }

        if (!in_array($data['type'], Transaction::TYPES)) {
            return $this->json(['message' => 'Invalid type'], 400);
        }

        $transaction = new Transaction();
        $transaction->setLabel($data['label']);
        $transaction->setAmount((float) $data['amount']);
        $transaction->setCategory($data['category']);
        $transaction->setType($data['type']);
        $transaction->setUser($this->getUser());

        if (isset($data['date'])) {
            $transaction->setDate(new \DateTime($data['date']));
        }

        $em->persist($transaction);
        $em->flush();

        return $this->json($this->serialize($transaction), 201);
    }

    // PUT /api/transactions/{id}
    #[Route('/{id}', name: 'transactions_update', methods: ['PUT', 'PATCH'])]
    public function update(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $transaction = $em->getRepository(Transaction::class)->find($id);

        if (!$transaction || $transaction->getUser() !== $this->getUser()) {
            return $this->json(['message' => 'Transaction not found'], 404);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['label'])) $transaction->setLabel($data['label']);
        if (isset($data['amount'])) $transaction->setAmount((float) $data['amount']);
        if (isset($data['category'])) $transaction->setCategory($data['category']);
        if (isset($data['type'])) $transaction->setType($data['type']);
        if (isset($data['date'])) $transaction->setDate(new \DateTime($data['date']));

        $em->flush();

        return $this->json($this->serialize($transaction));
    }

    // DELETE /api/transactions/{id}
    #[Route('/{id}', name: 'transactions_delete', methods: ['DELETE'])]
    public function delete(int $id, EntityManagerInterface $em): JsonResponse
    {
        $transaction = $em->getRepository(Transaction::class)->find($id);

        if (!$transaction || $transaction->getUser() !== $this->getUser()) {
            return $this->json(['message' => 'Transaction not found'], 404);
        }

        $em->remove($transaction);
        $em->flush();

        return $this->json(['message' => 'Transaction deleted'], 200);
    }
}