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
    public $notNullMessage = 'Field "%transFieldName%" for "%locale%" locale should not be blank.';
    public $uniqSlug = 'Slug "%slug%" for "%locale%" locale already exists.';

    /**
     * @return string
     */
    public function validatedBy()
    {
        return 'validator.unique.page.translatable';
    }

    /**
     * @return string
     */
    public function getTargets()
    {
        return self::CLASS_CONSTRAINT;
    }
}