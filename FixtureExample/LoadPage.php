<?php

namespace Axioma\PageBundle\FixtureExample;

use Doctrine\Common\DataFixtures\AbstractFixture;
use Doctrine\Common\Persistence\ObjectManager;
use Faker\Factory;
use Axioma\PageBundle\Entity\Page;
use Axioma\PageBundle\Entity\PageTranslation;

class LoadPage extends AbstractFixture
{
    /**
     * {@inheritDoc}
     */
    public function load(ObjectManager $manager)
    {
        $locales = ['ru', 'en'];

        $faker['ru'] = Factory::create('ru_RU');
        $faker['en'] = Factory::create('en_EN');

        $fixturesCount = 5;

        while ($fixturesCount) {

            $page = new Page();

            foreach ($locales as $locale) {
                $page
                    ->setKeyword($faker[$locale]->word())
                    ->setIsActive((bool)rand(0, 1));

                $trans = new PageTranslation();
                $trans->setField('title');
                $trans->setContent($faker[$locale]->word());
                $trans->setLocale($locale);
                $page->addTranslation($trans);

                $trans = new PageTranslation();
                $trans->setField('slug');
                $trans->setContent(null);
                $trans->setLocale($locale);
                $page->addTranslation($trans);

                $trans = new PageTranslation();
                $trans->setField('content');
                $trans->setContent('<p>'.$faker[$locale]->text(mt_rand(100,400)).'</p>');
                $trans->setLocale($locale);
                $page->addTranslation($trans);

                $manager->persist($page);
            }

            $fixturesCount--;
        }

        $manager->flush();
    }
}