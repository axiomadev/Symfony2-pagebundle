<?php

namespace Axioma\PageBundle\DependencyInjection;

use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;

/**
 * This is the class that loads and manages your bundle configuration
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html}
 */
class PageExtension extends Extension
{
    /**
     * {@inheritDoc}
     */
    public function load(array $configs, ContainerBuilder $container)
    {
        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);


        $this->mapParameters($config, $container, array(
            'class' => array(
                'entity' => 'axioma_page.class.entity',
                'admin'  => 'axioma_page.class.admin',
            ),
            'admin' => array(
                'show_seo_fields' => 'axioma_page.admin.show_seo_fields',
                'group'           => 'axioma_page.admin.group',
                'label'           => 'axioma_page.admin.label',
            )
        ));

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yml');
    }

    /**
     * Maps necessary config parameters to the global parameter scope ($container->setParameter()).
     *
     * @param array            $config Bundle config array
     * @param ContainerBuilder $container
     * @param array            $names Array of parameters to be mapped. Must consist of the following structure:
     *                                  [
     *                                      'config_key' => 'mapped_config_key',
     *                                      'config_key2' => [
     *                                          'config_key3' => 'mapped_config_key3',
     *                                      ]
     *                                  ]
     */
    protected function mapParameters(array $config, ContainerBuilder $container, array $names)
    {
        foreach ($config as $key => $value) {
            if (!array_key_exists($key, $names)) {
                continue;
            }

            $mappedElement = $names[$key];

            if (is_array($value)) {
                foreach ($value as $childKey => $childValue) {
                    if (!array_key_exists($childKey, $mappedElement)) {
                        continue;
                    }

                    if (is_array($childValue)) {
                        $this->remapParameters($childValue, $container, $mappedElement);
                    } else {
                        $container->setParameter($mappedElement[$childKey], $childValue);
                    }
                }
            } else {
                $container->setParameter($mappedElement, $value);
            }
        }
    }
}
