<?php

namespace App\Controller;

use Doctrine\DBAL\Exception\ConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Exception;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class UserPasswordController extends AbstractController
{
    public function __invoke(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        Security $security,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        /** @var \App\Entity\User $user */
        $user = $security->getUser();

        $inputData = json_decode($request->getContent(), true);

        if (isset($inputData['oldPassword']) && $inputData['oldPassword'] != '') {
            $isValid = $passwordHasher->isPasswordValid($user, $inputData['oldPassword']);
        } else {
            return new JsonResponse(['success' => false, 'message' => 'Mot de passe actuel non renseigné'], 422);
        }

        // Hash du mot de passe
        if (isset($inputData['password']) && $isValid) {

            try {
                $user->setPassword($inputData['password']);
                $error = $validator->validate($user, null, ['newpassword:write']);
                if (count($error) > 0) {
                    return new JsonResponse(['success' => false, 'message' => $error[0]->getMessage()], 422);
                }
                $hashed = $passwordHasher->hashPassword($user, $inputData['password']);
                $user->setPassword($hashed);

                $em->persist($user);
                $em->flush();

                return new JsonResponse(['success' => true], 200);
            } catch (Exception $e) {
                return new JsonResponse(['success' => false, 'message' => $e->getMessage()], 422);
            }
        } else {
            return new JsonResponse(['success' => false, 'message' => 'Mot de passe actuel invalide'], 422);
        }
    }
}
