<?php

namespace Axioma\PageBundle\Twig;

use Doctrine\ORM\EntityManager;

/**
 * Class PageBundleExtension
 *
 * @package Axioma\PageBundle\Twig
 */
class PageExtension extends \Twig_Extension
{
    /**
     * @var EntityManager $em
     */
    protected $em;

    /**
     * Construct
     *
     * @param EntityManager $em
     */
    public function __construct(EntityManager $em)
    {
        $this->em = $em;
    }

    /**
     * @return array
     */
    public function getFunctions()
    {
        return [
            new \Twig_SimpleFunction('axioma_get_page', [$this, 'getPage'])
        ];
    }

    /**
     * @param string $keyword
     * @param bool   $wholeObject
     *
     * @return mixed
     * @throws \Exception
     */
    public function getPage($keyword, $wholeObject = false)
    {
        $repo = $this->em->getRepository('AxiomaPageBundle:Page');
        $page = $repo->findOneByKeyword($keyword);

        if (!$page) {
            throw new \Exception("Unable to find text page by keyword '$keyword'");
        }

        if ($wholeObject) {
            return $page;
        } else {
            return $page->getContent();
        }
    }

    /**
     * @return string
     */
    public function getName()
    {
        return 'axioma_pages';
    }
}