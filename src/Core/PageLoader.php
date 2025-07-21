<?php

namespace Axioma\PageBundle\Core;

use Axioma\PageBundle\Core\Exception\PageException;
use Axioma\PageBundle\Entity\Page;

class PageLoader
{
    private PageRepository $pageRepository;

    public function __construct(PageRepository $pageRepository)
    {
        $this->pageRepository = $pageRepository;
    }

    public function getOneByKeyword(string $keyword): Page
    {
        $page = $this->pageRepository->findOneByKeyword($keyword);

        if (null === $page) {
            throw new PageException();
        }

        return $page;
    }
}
