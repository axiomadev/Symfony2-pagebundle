<?php

namespace Axioma\PageBundle\Twig;

use Doctrine\ORM\EntityManagerInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class PageExtension extends AbstractExtension
{
    protected EntityManagerInterface $em;

    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    public function getFunctions()
    {
        return [
            new TwigFunction('axioma_get_page', $this->getPage(...)),
        ];
    }

    public function getPage(string $keyword, bool $wholeObject = false)
    {
        $repo = $this->em->getRepository('AxiomaPageBundle:Page');
        $page = $repo->findOneByKeyword($keyword);

        if (!$page) {
            throw new \Exception("Unable to find text page by keyword '$keyword'");
        }

        if ($wholeObject) {
            return $page;
        }

        return $page->getContent();
    }

    public function getName(): string
    {
        return 'axioma_pages';
    }
}
