<?php

namespace App\DataFixtures;

use App\Entity\Genre;
use App\Entity\Movie;
use App\Entity\Type;
use App\Entity\User;
use DateTimeImmutable;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
        
    }
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create("fr_FR");

        $genres = [];

        for ($i = 0; $i < 4; $i++) {
            $genre = new Genre()->setNom($faker->word());
            $genres[] = $genre;
            $manager->persist($genre);
        }

        $types = ["film", "serie"];

        $typeObjets = [];

        foreach ($types as $type) {
            $t = new Type();
            $t->setNom($type);
            $manager->persist($t);
            $typeObjets[] = $t;
        }

        for ($i = 0; $i < 25; $i++) {
            $nb = [0, 1, 2, 3];
            $film = new Movie();
            $film->setTitre($faker->words(2, true));
            $film->setDuree(rand(80, 150));
            $film->setDescription($faker->paragraph());
            $film->setDateSortie(DateTimeImmutable::createFromMutable($faker->dateTime()));
            $film->setType($typeObjets[rand(0, 1)]);
            
            for ($j = 0; $j < 2; $j++) {
                $rand = rand(0, count($nb) - 1);
                $film->addGenre($genres[$nb[$rand]]);
                array_splice($nb, $rand,1);
            }
            $manager->persist($film);
        }

        $user = new User();

        $user->setEmail("test@mail.com");
        $user->setPassword($this->hasher->hashPassword($user, "1234"));
        $user->setName("test");

        $manager->persist($user);


        $manager->flush();
    }
}
