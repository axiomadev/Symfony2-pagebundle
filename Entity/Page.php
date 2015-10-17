<?php

namespace Axioma\PageBundle\Entity;

use Axioma\PageBundle\Entity\MappedSuperclass\BaseTranslatablePage;
use Doctrine\ORM\Mapping AS ORM;

/**
 * Page entity
 *
 * @ORM\Entity
 * @ORM\Table(name="pages")
 *
 * @Axioma\PageBundle\Validator\Constraints\Translatable
 *
 * @Gedmo\Mapping\Annotation\TranslationEntity(class="Axioma\PageBundle\Entity\PageTranslation")
 */
class Page extends BaseTranslatablePage implements PageInterface
{
}