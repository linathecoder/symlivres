<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Livres;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class LivresFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($j = 1; $j <= 3; $j++) {
            $cat = new Categorie();
            $cat->setLibelle($faker->word());
            $cat->setSlug($faker->slug());
            $cat->setDescription($faker->sentence());

            $manager->persist($cat);

            for ($i = 1; $i <= 15; $i++) {
                $livre = new Livres();
                $livre->setTitre($faker->sentence());
                $livre->setImage('https://picsum.photos/200');
                $livre->setResume($faker->text());
                $livre->setPrix($faker->numberBetween(10, 200));
                $livre->setEditeur($faker->company());
                $livre->setDateEdition(new \DateTime($faker->date()));
                $livre->setCategorie($cat);

                $manager->persist($livre);
            }
        }

        $manager->flush();
    }
}