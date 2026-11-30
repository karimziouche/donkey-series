<?php

namespace App\DataFixtures;

use App\Entity\Program;
use App\Entity\Season;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class SeasonFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        for ($p = 0; $p < 5; $p++) {
            for ($s = 1; $s <= 3; $s++) {
            $season = new Season();
            $season->setNumber($s);
            $season->setYear(2010 + $s);
            $season->setName('Saison' . $s);
            $season->setProgram($this->getReference('program_' . $p, Program::class));

            $manager->persist($season);
            $this->addReference('season_' . $p . '_' . $s, $season);
            }
        }
        $manager->flush();
    }
    public function getDependencies(): array
    {
        return [
            ProgramFixtures::class,
        ];
    }
}
