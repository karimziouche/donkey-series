<?php

namespace App\DataFixtures;

use App\Service\Slugify;
use App\Entity\Season;
use App\Entity\Episode;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class EpisodeFixtures extends Fixture implements DependentFixtureInterface
{
    public function __construct(private Slugify $slugify)
    {
    }
    public function load(ObjectManager $manager): void
    {
        for ($p = 0; $p < 5; $p++) {
            for ($s = 1; $s <= 3; $s++) {                    for ($e = 1; $e <= 3; $e++) {
                $episode = new Episode();
                $episode->setNumber($e);
                $episode->setName('Episode' . $e);
                $episode->setDescription('Description de l\'épisode ' . $e . ' de la saison ' . $s);
                $episode->setSeason($this->getReference('season_' . $p . '_' . $s, Season::class));
                $episode->setSlug($this->slugify->generate(ProgramFixtures::PROGRAMS[$p]['title'] . ' saison ' . $s . ' episode ' . $e));

                $manager->persist($episode);
                }
            }
        }
        $manager->flush();
        }
    public function getDependencies(): array
    {
        return [
            SeasonFixtures::class,
        ];
    }
}
