<?php

namespace Axioma\PageBundle\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ORM\Entity
 * @ORM\Table(name="page")
 * @UniqueEntity(fields="keyword")
 */
#[ORM\Entity]
#[ORM\Table(name: 'page')]
#[UniqueEntity(fields: 'keyword')]
class Page
{
    /**
     * @ORM\Id
     * @ORM\Column(type="integer")
     * @ORM\GeneratedValue(strategy="AUTO")
     */
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private int $id;

    /**
     * @ORM\Column(type="string", unique=true, length=255, nullable=true)
     * @Gedmo\Slug(fields={"title"})
     */
    #[ORM\Column(type: Types::STRING, length: 255, unique: true, nullable: true)]
    #[Gedmo\Slug(fields: ['title'])]
    private ?string $slug = null;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Assert\NotBlank()
     */
    #[ORM\Column(type: Types::STRING, length: 255, nullable: true)]
    #[Assert\NotBlank]
    private ?string $title = null;

    /**
     * @ORM\Column(type="text", nullable=true)
     * @Assert\NotBlank()
     */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\NotBlank]
    private ?string $content = null;

    /**
     * @ORM\Column(type="text", name="seo_keywords", nullable=true)
     */
    #[ORM\Column(name: 'seo_keywords', type: Types::TEXT, nullable: true)]
    private ?string $seoKeywords = null;

    /**
     * @ORM\Column(type="text", name="seo_description", nullable=true)
     */
    #[ORM\Column(name: 'seo_description', type: Types::TEXT, nullable: true)]
    private ?string $seoDescription = null;

    /**
     * @ORM\Column(type="string", unique=true, length=255, nullable=true)
     * @Assert\NotBlank()
     */
    #[ORM\Column(type: Types::STRING, length: 255, unique: true, nullable: true)]
    #[Assert\NotBlank]
    private ?string $keyword = null;

    public function getId(): int
    {
        return $this->id ?? 0;
    }

    public function setSlug(?string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setTitle(?string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setContent(?string $content): self
    {
        $this->content = $content;

        return $this;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setSeoKeywords(?string $seoKeywords): self
    {
        $this->seoKeywords = $seoKeywords;

        return $this;
    }

    public function getSeoKeywords(): ?string
    {
        return $this->seoKeywords;
    }

    public function setSeoDescription(?string $seoDescription): self
    {
        $this->seoDescription = $seoDescription;

        return $this;
    }

    public function getSeoDescription(): ?string
    {
        return $this->seoDescription;
    }

    public function setKeyword(?string $keyword): self
    {
        $this->keyword = $keyword;

        return $this;
    }

    public function getKeyword(): ?string
    {
        return $this->keyword;
    }

    public function __toString(): string
    {
        return $this->getTitle() ?: '';
    }
}
