<?php

namespace Axioma\PageBundle\Entity\MappedSuperclass;

use Axioma\PageBundle\Entity\PageInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping AS ORM;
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
class BaseTranslatablePage extends BasePage implements PageInterface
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

    function __construct()
    {
        $this->translations = new ArrayCollection();
    }

    /**
     * @inheritDoc
     */
    public function getTitle()
    {
        return $this->translate()->getTitle();
    }

    /**
     * @inheritDoc
     */
    public function getContent()
    {
        return $this->translate()->getContent();
    }

    /**
     * @inheritDoc
     */
    public function getSeoTitle()
    {
        return $this->translate()->getSeoTitle();
    }

    /**
     * @inheritDoc
     */
    public function getSeoKeywords()
    {
        return $this->translate()->getSeoKeywords();
    }

    /**
     * @inheritDoc
     */
    public function getSeoDescription()
    {
        return $this->translate()->getSeoDescription();
    }
}
