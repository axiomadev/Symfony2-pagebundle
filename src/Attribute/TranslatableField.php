<?php

namespace Axioma\PageBundle\Attribute;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class TranslatableField
{
    public function __construct(public bool $value = true)
    {
    }
}
