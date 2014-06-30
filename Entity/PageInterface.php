<?php

namespace Axioma\PageBundle\Entity;

/**
 * Class PageInterface
 * @package Axioma\PageBundle\Entity
 *
 * @interface
 */
interface PageInterface
{
    /**
     * Sets keyword (used by developer).
     *
     * @param string $keyword
     *
     * @return mixed
     */
    public function setKeyword($keyword);

    /**
     * Gets keyword (used by developer).
     *
     * @return string
     */
    public function getKeyword();

    /**
     * Sets title.
     *
     * @param string $title
     *
     * @return mixed
     */
    public function setTitle($title);

    /**
     * Gets title.
     *
     * @return string
     */
    public function getTitle();

    /**
     * Sets slug.
     *
     * @param string $slug
     *
     * @return mixed
     */
    public function setSlug($slug);

    /**
     * Gets slug.
     *
     * @return string
     */
    public function getSlug();

    /**
     * Sets content.
     *
     * @param string $content
     *
     * @return mixed
     */
    public function setContent($content);

    /**
     * Gets content.
     *
     * @return string
     */
    public function getContent();

    /**
     * Sets SEO keywords.
     *
     * @param string $seoKeywords
     *
     * @return mixed
     */
    public function setSeoKeywords($seoKeywords);

    /**
     * Gets SEO keywords.
     *
     * @return string
     */
    public function getSeoKeywords();

    /**
     * Sets SEO description.
     *
     * @param string $seoDescription
     *
     * @return mixed
     */
    public function setSeoDescription($seoDescription);

    /**
     * Gets SEO description.
     *
     * @return string
     */
    public function getSeoDescription();
} 