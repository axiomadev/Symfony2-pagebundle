<?php

namespace Axioma\PageBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * Class Translatable
 *
 * @Annotation
 * @package Axioma\PageBundle\Validator\Constraints
 */
class Translatable extends Constraint
{
    /** @var string */
    public $notNullMessage = 'Field "%transFieldName%" for "%locale%" locale should not be blank.';

    /**
     * @return string
     */
    public function validatedBy()
    {
        return 'validator.page.translatable';
    }

    /**
     * @return string
     */
    public function getTargets()
    {
        return self::CLASS_CONSTRAINT;
    }
}