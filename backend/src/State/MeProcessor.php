<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Movie;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class MeProcessor implements ProcessorInterface
{
    public function __construct(
        private Security $security,
        private EntityManagerInterface $entityManager,
        private DenormalizerInterface $denormalizer
    ) {}
    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        /** @var \App\Entity\User $user */
        $user = $this->security->getUser();
        
        $inputData = $context['request']->toArray();

        if (isset($inputData['email'])) {
            $user->setEmail($data->getEmail());
        }

        if (isset($inputData['name'])) {
            $user->setName($data->getName());
        }

        if (isset($inputData['newFavorite'])) {
            $favorite = $this->denormalizer->denormalize(
                $inputData['newFavorite'],
                Movie::class,
                'api_platform_iri'
            );

            $user->addFavorite($favorite);
        }

        if (isset($inputData['oldFavorite'])) {
            $favorite = $this->denormalizer->denormalize(
                $inputData['oldFavorite'],
                Movie::class,
                'api_platform_iri'
            );

            $user->removeFavorite($favorite);
        }

        $this->entityManager->flush();

        return $user;
    }
}
