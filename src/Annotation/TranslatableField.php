<?php

namespace Axioma\PageBundle\Annotation;

use Doctrine\Common\Annotations\Annotation;

/**
 * @Annotation
 */
class TranslatableField extends Annotation
{
    /** @var bool */
    public $value = true;
}
