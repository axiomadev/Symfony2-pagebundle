<?php

namespace Axioma\PageBundle\Annotation;

use Doctrine\Common\Annotations\Annotation;

/**
 * Class TranslatableField
 *
 * @Annotation
 * @package Axioma\PageBundle\Annotation
 */
class TranslatableField extends Annotation
{
    /** @var bool */
    public $value = true;
}