<?php

namespace Axioma\PageBundle\Entity;

use Doctrine\ORM\Mapping AS ORM;

/**
 * Page entity
 *
 * @ORM\Entity
 * @ORM\Table(name="axioma_pages")
 *
 * @Gedmo\Mapping\Annotation\TranslationEntity(class="Axioma\PageBundle\Entity\PageTranslation")
 */
class Page extends BasePage implements PageInterface
{
}