<?php

namespace Axioma\PageBundle\DependencyInjection;

use Doctrine\Common\Annotations\AnnotationReader;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\HttpKernel\DependencyInjection\Extension;
use Symfony\Component\DependencyInjection\Loader;

/**
 * This is the class that loads and manages your bundle configuration
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html}
 */
class AxiomaPageExtension extends Extension
{
    /**
     * {@inheritDoc}
     */
    public function load(array $configs, ContainerBuilder $container)
    {

        $configuration = new Configuration();
        $config = $this->processConfiguration($configuration, $configs);

        // Ignoring exceptions of this annotations,
        // because Gedmo\Translatable is required only when using i18n support.
        AnnotationReader::addGlobalIgnoredName('Gedmo\Mapping\Annotation\TranslationEntity');
        AnnotationReader::addGlobalIgnoredName('Gedmo\Mapping\Annotation\Translatable');

        // Ignoring these too, because Axioma AdminBundle is not a required dependency for this bundle.
        AnnotationReader::addGlobalIgnoredName('Axioma\AdminBundle\Validator\Constraints\Translatable');
        AnnotationReader::addGlobalIgnoredName('Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation');

        $this->mapParameters(
            $config,
            $container,
            [
                'i18n'  => 'axioma.page.i18n',
                'class' => [
                    'entity' => 'axioma.page.class.entity',
                    'admin'  => 'axioma.page.class.admin',
                ],
                'admin' => [
                    'translation_field_alias' => 'axioma.page.admin.translation_field_alias',
                    'show_seo_fields'         => 'axioma.page.admin.show_seo_fields',
                    'group'                   => 'axioma.page.admin.group',
                    'label'                   => 'axioma.page.admin.label',
                ]
            ]
        );

        $loader = new Loader\YamlFileLoader($container, new FileLocator(__DIR__ . '/../Resources/config'));
        $loader->load('services.yml');
    }

    /**
     * Maps necessary config parameters to the global parameter scope ($container->setParameter()).
     *
     * @param array            $config    Bundle config array
     * @param ContainerBuilder $container Service container
     * @param array            $names     Array of parameters to be mapped. Must consist of the following structure:
     *                                          [
     *                                              'config_key' => 'mapped_config_key',
     *                                              'config_key2' => [
     *                                                  'config_key3' => 'mapped_config_key3',
     *                                              ]
     *                                          ]
     */
    protected function mapParameters(array $config, ContainerBuilder $container, array $names)
    {
        foreach ($config as $key => $value) {
            if (!array_key_exists($key, $names)) {
                continue;
            }

            $mappedElement = $names[$key];

            if (!is_array($value)) {
                $container->setParameter($mappedElement, $value);

                continue;
            }

            // Otherwise, it is an array.
            foreach ($value as $childKey => $childValue) {
                if (!array_key_exists($childKey, $mappedElement)) {
                    continue;
                }

                if (is_array($childValue)) {
                    $this->mapParameters($childValue, $container, $mappedElement);
                } else {
                    $container->setParameter($mappedElement[$childKey], $childValue);
                }
            }
        }
    }
}
