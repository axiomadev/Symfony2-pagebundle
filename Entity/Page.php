<?php

namespace Axioma\PageBundle\Entity;

use Axioma\PageBundle\Entity\MappedSuperclass\BasePage;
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