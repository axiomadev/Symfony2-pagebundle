<?php

namespace Axioma\PageBundle\Entity;

use Doctrine\ORM\Mapping AS ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="pages")
 */
class Page extends BasePage implements PageInterface
{
}