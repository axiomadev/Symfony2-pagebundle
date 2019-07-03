<?php

namespace Axioma\PageBundle\Entity;

use Axioma\PageBundle\Entity\MappedSuperclass\BaseTranslatablePage;
use Doctrine\ORM\Mapping AS ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;

/**
 * Page entity
 *
 * @ORM\Entity
 * @ORM\Table(name="pages")
 *
 * @Axioma\PageBundle\Validator\Constraints\Translatable
 */
class Page extends BaseTranslatablePage implements PageInterface
{
    use ORMBehaviors\Translatable\Translatable;
}

