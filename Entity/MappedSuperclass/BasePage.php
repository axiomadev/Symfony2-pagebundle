<?php

namespace Axioma\PageBundle\Entity\MappedSuperclass;

use Axioma\PageBundle\Entity\PageInterface;
use Axioma\PageBundle\Entity\PageTranslation;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping AS ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

/**
 * Class BasePage
 *
 * @package Axioma\PageBundle\Entity\MappedSuperclass
 *
 * @ORM\MappedSuperclass
 * @ORM\HasLifecycleCallbacks
 *
 * @UniqueEntity(fields="keyword")
 */
class BasePage implements PageInterface
{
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
     * @Gedmo\Mapping\Annotation\Slug(fields={"title"})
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
     * @Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation(notNull=true)
     *
     * @Gedmo\Mapping\Annotation\Translatable
     */
    protected $title;

    /**
     * @var string
     *
     * @ORM\Column(type="text", nullable=false)
     *
     * @Assert\NotBlank()
     * @Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation(notNull=true)
     *
     * @Gedmo\Mapping\Annotation\Translatable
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
     * @Gedmo\Mapping\Annotation\Translatable
     */
    protected $seoTitle;

    /**
     * @var string
     *
     * @ORM\Column(name="seo_keywords", type="text", nullable=true)
     *
     * @Gedmo\Mapping\Annotation\Translatable
     */
    protected $seoKeywords;

    /**
     * @var string
     *
     * @ORM\Column(name="seo_description", type="text", nullable=true)
     *
     * @Gedmo\Mapping\Annotation\Translatable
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

    /**
     * @return string
     */
    public function __toString()
    {
        return $this->getTitle() ?: '';
    }

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->translations = new ArrayCollection();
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
     * {@inheritdoc}
     */
    public function setSlug($slug)
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getSlug()
    {
        return $this->slug;
    }

    /**
     * {@inheritdoc}
     */
    public function setTitle($title)
    {
        $this->title = $title;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getTitle()
    {
        return $this->title;
    }

    /**
     * {@inheritdoc}
     */
    public function setContent($content)
    {
        $this->content = $content;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getContent()
    {
        return $this->content;
    }

    /**
     * @ORM\PrePersist
     *
     * @return $this
     */
    public function setCreatedAt()
    {
        $this->createdAt = new \Datetime();

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * @ORM\PreUpdate
     * @ORM\PrePersist
     *
     * @return $this
     */
    public function setUpdatedAt()
    {
        $this->updatedAt = new \Datetime();

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    /**
     * {@inheritdoc}
     */
    public function setSeoTitle($seoTitle)
    {
        $this->seoTitle = $seoTitle;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getSeoTitle()
    {
        return $this->seoTitle;
    }

    /**
     * {@inheritdoc}
     */
    public function setSeoKeywords($seoKeywords)
    {
        $this->seoKeywords = $seoKeywords;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getSeoKeywords()
    {
        return $this->seoKeywords;
    }

    /**
     * {@inheritdoc}
     */
    public function setSeoDescription($seoDescription)
    {
        $this->seoDescription = $seoDescription;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getSeoDescription()
    {
        return $this->seoDescription;
    }

    /**
     * {@inheritdoc}
     */
    public function setKeyword($keyword)
    {
        $this->keyword = $keyword;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getKeyword()
    {
        return $this->keyword;
    }

    /**
     * {@inheritdoc}
     */
    public function isActive()
    {
        return $this->active;
    }

    /**
     * {@inheritdoc}
     */
    public function setActive($active)
    {
        $this->active = $active;

        return $this;
    }

    /**
     * {@inheritdoc}
     */
    public function getActive()
    {
        return $this->isActive();
    }

    /**
     * Add translations
     *
     * @param $translation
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