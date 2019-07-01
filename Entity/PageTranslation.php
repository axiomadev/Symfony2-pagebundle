<?php

namespace Axioma\PageBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Sonata\TranslationBundle\Model\Gedmo\AbstractPersonalTranslation;

/**
 * PageTranslation entity
 *
 * @ORM\Entity
 * @ORM\Table(name="pages_translation",
 *      uniqueConstraints={@ORM\UniqueConstraint(name="page_translation_unique_idx", columns={
 *          "locale", "object_id", "field"
 *      })}
 * )
 */
class PageTranslation extends AbstractPersonalTranslation implements PageTranslationInterface
{
    /**
     * @ORM\ManyToOne(targetEntity="Axioma\PageBundle\Entity\Page", inversedBy="translations")
     * @ORM\JoinColumn(name="object_id", referencedColumnName="id", onDelete="CASCADE", nullable=false)
     */
    protected $object;
}
