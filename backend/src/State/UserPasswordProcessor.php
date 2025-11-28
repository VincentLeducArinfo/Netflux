<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class UserPasswordProcessor implements ProcessorInterface
{
    public function __construct(
        private UserPasswordHasherInterface $passwordHasher,
        private EntityManagerInterface $em,
        private Security $security
    ) {}

    /**
     * @param User $data
     */
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        /** @var \App\Entity\User $user */
        $user = $this->security->getUser();

        $inputData = $context['request']->toArray();

        if (isset($inputData['oldPassword'])) {
            $isValid = $this->passwordHasher->isPasswordValid($user, $inputData['oldPassword']);
        }

        // Hash du mot de passe
        if ($data instanceof User && $data->getPassword() && $isValid) {
            $hashed = $this->passwordHasher->hashPassword($data, $data->getPassword());
            $user->setPassword($hashed);
        }

        $this->em->flush();

        return $user;
    }
}
