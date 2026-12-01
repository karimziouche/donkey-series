<?php

namespace App\DataFixtures;

use App\Service\Slugify;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Override;
use App\Entity\Actor;
use App\Entity\Category;
use App\Entity\Program;

class ProgramFixtures extends Fixture implements DependentFixtureInterface
{
    public const PROGRAMS = [
        [
            'title' => 'Walking Dead',
            'summary' => 'Le policier Rick Grimes se réveille après un long come et découvre un monde envahi par les morts-vivants.',
            'category' => 'category_4',
        ],
        [
            'title' => 'The Boys',
            'summary' => 'Un groupe de justiciers décide de s\'attaquer à des super-héros corrompus.',
            'category' => 'category_0',
        ],
        [
            'title' => 'Lost',
            'summary' => 'Les survivants d\'un crash d\'avion se retrouvent sur une île mystérieuse.',
            'category' => 'category_1',
        ],
        [
            'title' => 'Arcane',
            'summary' => 'Deux soeurs se retrouvent dans des camps opposés, entre la cité de Piltover et les bas-fonds de Zaun.',
            'category' => 'category_2',
        ],
        [
            'title' => 'Stranger Things',
            'summary' => 'Dans une petite ville, des enfants affrontent des phénomènes surnaturels après la dispartion de leur ami.',
            'category' => 'category_3',
        ],
    ];
    public function __construct(private Slugify $slugify)
    {
    }
    public function load(ObjectManager $manager): void
    {
            foreach (self::PROGRAMS as $key => $programData) {
            $program = new Program();
            $program->setTitle($programData['title']);
            $program->setSummary($programData['summary']);
            $program->setCategory($this->getReference($programData['category'], Category::class));
            $program->setSlug($this->slugify->generate($programData['title']));

            for ($i = 0; $i < 5; $i++) {
                $program->addActor($this->getReference('actor_' . $i, Actor::class));
            }

            $manager->persist($program);
            $this->addReference('program_' . $key, $program);
        }

        $manager->flush();
    }

    #[Override]
    public function getDependencies(): array
    {
        return [
            ActorFixtures::class,
            CategoryFixtures::class,
        ];
    }
}
