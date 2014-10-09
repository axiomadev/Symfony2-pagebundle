<?php

namespace Axioma\PageBundle\Twig;

use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Class PageBundleExtension
 *
 * @package Axioma\PageBundle\Twig
 */
class PageExtension extends \Twig_Extension
{
    /**
     * @var ContainerInterface $container
     */
    protected $container;

    /**
     * Construct
     *
     * @param ContainerInterface $container
     */
    public function __construct(ContainerInterface $container)
    {
        $this->container = $container;
    }

    /**
     * @return array
     */
    public function getFunctions()
    {
        return [
            new \Twig_SimpleFunction('textpage', [$this, 'getTextPage'])
        ];
    }

    /**
     * @param string $keyword
     * @param bool   $wholeObject
     *
     * @return mixed
     * @throws \Exception
     */
    public function getTextPage($keyword, $wholeObject = false)
    {
        $repo = $this->container->get('doctrine')->getRepository('AxiomaPageBundle:Page');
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
        return 'axioma_page';
    }
}