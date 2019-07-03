<?php

namespace Axioma\PageBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Knp\DoctrineBehaviors\Model as ORMBehaviors;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * PageTranslation entity
 *
 * @ORM\Entity
 */
class PageTranslation
{
    use ORMBehaviors\Translatable\Translation;

    /**
     * @var string
     *
     * @ORM\Column(type="string", length=255, nullable=false)
     *
     * @Assert\NotBlank()
     * @Assert\Length(max=255)
     * @Axioma\PageBundle\Annotation\TranslatableField
     */
    protected $title;

    /**
     * @var string
     *
     * @ORM\Column(type="text", nullable=false)
     *
     * @Assert\NotBlank()
     * @Axioma\PageBundle\Annotation\TranslatableField
     */
    protected $content;

    /**
     * @var string|null
     *
     * @ORM\Column(name="seo_title", length=64, type="string", nullable=true)
     *
     * @Assert\Length(max=64)
     */
    protected $seoTitle;

    /**
     * @var string|null
     *
     * @ORM\Column(name="seo_keywords", type="text", nullable=true)
     */
    protected $seoKeywords;

    /**
     * @var string|null
     *
     * @ORM\Column(name="seo_description", type="text", nullable=true)
     */
    protected $seoDescription;

    /**
     * @return string
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string $title
     * @return PageTranslation
     */
    public function setTitle(string $title): PageTranslation
    {
        $this->title = $title;
        return $this;
    }

    /**
     * @return string
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * @param string $content
     * @return PageTranslation
     */
    public function setContent(string $content): PageTranslation
    {
        $this->content = $content;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getSeoTitle(): ?string
    {
        return $this->seoTitle;
    }

    /**
     * @param string|null $seoTitle
     * @return PageTranslation
     */
    public function setSeoTitle(?string $seoTitle): PageTranslation
    {
        $this->seoTitle = $seoTitle;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getSeoKeywords(): ?string
    {
        return $this->seoKeywords;
    }

    /**
     * @param string|null $seoKeywords
     * @return PageTranslation
     */
    public function setSeoKeywords(?string $seoKeywords): PageTranslation
    {
        $this->seoKeywords = $seoKeywords;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getSeoDescription(): ?string
    {
        return $this->seoDescription;
    }

    /**
     * @param string|null $seoDescription
     * @return PageTranslation
     */
    public function setSeoDescription(?string $seoDescription): PageTranslation
    {
        $this->seoDescription = $seoDescription;
        return $this;
    }
}
