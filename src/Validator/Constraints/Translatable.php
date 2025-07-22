<?php

namespace Axioma\PageBundle\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class Translatable extends Constraint
{
    public string $notNullMessage = 'Field "%transFieldName%" for "%locale%" locale should not be blank.';

    public function validatedBy(): string
    {
        return 'validator.page.translatable';
    }

    public function getTargets(): string
    {
        return self::CLASS_CONSTRAINT;
    }
}
