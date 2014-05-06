<?php

namespace Axioma\PageBundle\Entity;

use Doctrine\ORM\Mapping AS ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Gedmo\Mapping\Annotation as Gedmo;
use Axioma\PageBundle\Entity\PageTranslation;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation;
use Axioma\AdminBundle\Validator\Constraints as AxiomaAssert;

/**
 * @ORM\Entity
 * @ORM\Table(name="pages")
 * @Gedmo\TranslationEntity(class="Axioma\PageBundle\Entity\PageTranslation")
 * @AxiomaAssert\Translatable
 * @UniqueEntity(fields = "keyword")
 */
class Page
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    private $id;

    /**
     * @TranslatableFieldAnnotation(uniqSlug=true)
     * @Gedmo\Translatable
     * @ORM\Column(type="string", unique=true, length=255, nullable=true)
     * @Gedmo\Slug(fields={"title"})
     */
    protected $slug;

    /**
     * @TranslatableFieldAnnotation(notNull=true)
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Gedmo\Translatable
     */
    protected $title;

    /**
     * @TranslatableFieldAnnotation(notNull=true)
     * @ORM\Column(type="text", nullable=true)
     * @Gedmo\Translatable
     */
    protected $content;

    /**
     * @ORM\Column(type="text", nullable=true)
     * @Gedmo\Translatable
     */
    protected $seo_keywords;

    /**
     * @ORM\Column(type="text", nullable=true)
     * @Gedmo\Translatable
     */
    protected $seo_description;

    /**
     * @ORM\Column(type="string", unique=true, length=255, nullable=true)
     * @Assert\NotBlank()
     */
    protected $keyword;

    /**
     * @ORM\OneToMany(targetEntity="PageTranslation", mappedBy="object", cascade={"persist", "remove"})
     * @var Collection
     */
    protected $translations;

    /**
     * @ORM\Column(type="boolean", nullable=true, name="is_active")
     */
    private $isActive = false;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->translations = new \Doctrine\Common\Collections\ArrayCollection();
    }

    /**
     * Get object vars
     *
     * @return array
     */
    public function getObjectVars()
    {
        return get_object_vars($this);
    }

    /**
     * Get id
     *
     * @return integer
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set slug
     *
     * @param string $slug
     * @return Page
     */
    public function setSlug($slug)
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * Get slug
     *
     * @return string
     */
    public function getSlug()
    {
        return $this->slug;
    }

    /**
     * Set title
     *
     * @param string $title
     * @return Page
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * Get title
     *
     * @return string
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * Set content
     *
     * @param string $content
     * @return Page
     */
    public function setContent($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * Get content
     *
     * @return string
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * Set seo_keywords
     *
     * @param string $seoKeywords
     * @return Page
     */
    public function setSeoKeywords($seoKeywords)
    {
        $this->seo_keywords = $seoKeywords;

        return $this;
    }

    /**
     * Get seo_keywords
     *
     * @return string
     */
    public function getSeoKeywords()
    {
        return $this->seo_keywords;
    }

    /**
     * Set seo_description
     *
     * @param string $seoDescription
     * @return Page
     */
    public function setSeoDescription($seoDescription)
    {
        $this->seo_description = $seoDescription;

        return $this;
    }

    /**
     * Get seo_description
     *
     * @return string
     */
    public function getSeoDescription()
    {
        return $this->seo_description;
    }

    /**
     * Set keyword
     *
     * @param string $keyword
     * @return Page
     */
    public function setKeyword($keyword)
    {
        $this->keyword = $keyword;

        return $this;
    }

    /**
     * Get keyword
     *
     * @return string
     */
    public function getKeyword()
    {
        return $this->keyword;
    }

    /**
     * @return string
     */
    public function __toString()
    {
        return (string)$this->getTitle();
    }

    /**
     * Add translations
     *
     * @param \Axioma\PageBundle\Entity\PageTranslation $trans
     * @return \Axioma\PageBundle\Entity\Page
     */
    public function addTranslation(PageTranslation $trans)
    {
        if (!$this->translations->contains($trans)) {
            $trans->setObject($this);
            $this->translations->add($trans);
        }

        return $this;
    }

    /**
     * Remove translations
     *
     * @param \Axioma\PageBundle\Entity\PageTranslation $translations
     */
    public function removeTranslation(PageTranslation $translations)
    {
        $this->translations->removeElement($translations);
    }

    /**
     * Get translations
     *
     * @return \Doctrine\Common\Collections\Collection
     */
    public function getTranslations()
    {
        return $this->translations;
    }

    /**
     * Set isActive
     *
     * @param boolean $isActive
     * @return Page
     */
    public function setIsActive($isActive)
    {
        $this->isActive = $isActive;

        return $this;
    }

    /**
     * Get isActive
     *
     * @return boolean
     */
    public function getIsActive()
    {
        return $this->isActive;
    }
}