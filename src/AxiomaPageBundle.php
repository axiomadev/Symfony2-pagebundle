<?php

namespace Axioma\PageBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class AxiomaPageBundle extends Bundle
{
    /**
     * Configure the Symfony 5 directory structure
     * TODO: #symfony61 Remove this method and extend from AbstractBundle
     *
     * @return string
     */
    public function getPath(): string
    {
        if (null === $this->path) {
            $reflected = new \ReflectionObject($this);
            $this->path = \dirname($reflected->getFileName(), 2);
        }

        return $this->path;
    }
}
