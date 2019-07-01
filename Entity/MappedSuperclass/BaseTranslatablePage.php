<?php

namespace Axioma\PageBundle\Entity\MappedSuperclass;

use Axioma\PageBundle\Entity\PageInterface;
use Axioma\PageBundle\Entity\PageTranslation;
use Axioma\PageBundle\Entity\PageTranslationInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping AS ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Sonata\TranslationBundle\Model\Gedmo\TranslatableInterface;
use Sonata\TranslationBundle\Traits\Gedmo\PersonalTranslatableTrait;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * Class BaseTranslatablePage
 *
 * @package Axioma\PageBundle\Entity\MappedSuperclass
 *
 * @ORM\MappedSuperclass
 * @ORM\HasLifecycleCallbacks
 *
 * @UniqueEntity("keyword")
 */
class BaseTranslatablePage extends BasePage implements PageInterface, TranslatableInterface
{
    use PersonalTranslatableTrait;

    /**
     * @var int
     *
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    protected $id;

    /**
     * @var string
     *
     * @ORM\Column(type="string", unique=true, length=255, nullable=false)
     *
     * @Assert\NotBlank()
     * @Assert\Length(max=255)
     * @Assert\Regex(
     *      pattern="/^[a-z0-9-_]+$/",
     *      message="admin.page.keywordError"
     * )
     */
    protected $keyword;

    /**
     * @var string
     *
     * @ORM\Column(type="string", unique=true, length=255, nullable=false)
     *
     * @Gedmo\Slug(fields={"title"})
     */
    protected $slug;

    /**
     * @var boolean
     *
     * @ORM\Column(name="is_active", type="boolean", nullable=false)
     */
    protected $active = true;

    /**
     * @var string
     *
     * @ORM\Column(type="string", length=255, nullable=false)
     *
     * @Assert\NotBlank()
     * @Assert\Length(max=255)
     * @Axioma\PageBundle\Annotation\TranslatableField
     *
     * @Gedmo\Translatable
     */
    protected $title;

    /**
     * @var string
     *
     * @ORM\Column(type="text", nullable=false)
     *
     * @Assert\NotBlank()
     * @Axioma\PageBundle\Annotation\TranslatableField
     *
     * @Gedmo\Translatable
     */
    protected $content;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="created_at", type="datetime", nullable=false)
     */
    protected $createdAt;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="updated_at", type="datetime", nullable=false)
     */
    protected $updatedAt;

    /**
     * @var string
     *
     * @ORM\Column(name="seo_title", length=64, type="string", nullable=true)
     *
     * @Assert\Length(max=64)
     *
     * @Gedmo\Translatable
     */
    protected $seoTitle;

    /**
     * @var string
     *
     * @ORM\Column(name="seo_keywords", type="text", nullable=true)
     *
     * @Gedmo\Translatable
     */
    protected $seoKeywords;

    /**
     * @var string
     *
     * @ORM\Column(name="seo_description", type="text", nullable=true)
     *
     * @Gedmo\Translatable
     */
    protected $seoDescription;

    /**
     * @var PageTranslation[]|ArrayCollection
     *
     * @ORM\OneToMany(
     *      targetEntity="Axioma\PageBundle\Entity\PageTranslation",
     *      mappedBy="object",
     *      cascade={"persist", "remove"}
     * )
     */
    protected $translations;

    function __construct()
    {
        $this->translations = new ArrayCollection();
    }

    /**
     * Add translations
     *
     * @param PageTranslationInterface $translation
     *
     * @return $this
     */
    public function addTranslation($translation)
    {
        if (!$this->translations->contains($translation)) {
            $translation->setObject($this);
            $this->translations[] = $translation;
        }

        return $this;
    }

    /**
     * Remove translations
     *
     * @param $translation
     *
     * @return $this
     */
    public function removeTranslation($translation)
    {
        $this->translations->removeElement($translation);

        return $this;
    }

    /**
     * Get translations
     *
     * @return ArrayCollection
     */
    public function getTranslations()
    {
        return $this->translations;
    }
}
