<?php

namespace Axioma\PageBundle\DependencyInjection;

use Axioma\PageBundle\Admin\PageAdmin;
use Axioma\PageBundle\Core\PageRepository;
use Axioma\PageBundle\Entity\Page;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

/**
 * This is the class that validates and merges configuration from your app/config files
 *
 * To learn more see {@link http://symfony.com/doc/current/cookbook/bundles/extension.html#cookbook-bundles-extension-config-class}
 */
class Configuration implements ConfigurationInterface
{
    /**
     * {@inheritDoc}
     */
    public function getConfigTreeBuilder(): TreeBuilder
    {
        $treeBuilder = new TreeBuilder(AxiomaPageExtension::ALIAS);
        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->booleanNode('i18n')
                    ->defaultFalse()
                ->end()
                ->arrayNode('class')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->scalarNode('entity')
                            ->defaultValue(Page::class)
                        ->end()
                        ->scalarNode('repository')
                            ->defaultValue(PageRepository::class)
                        ->end()
                        ->scalarNode('admin')
                            ->defaultValue(PageAdmin::class)
                        ->end()
                    ->end()
                ->end()
                ->arrayNode('admin')
                    ->addDefaultsIfNotSet()
                    ->children()
                        ->booleanNode('use_tabs')
                            ->defaultTrue()
                        ->end()
                        ->scalarNode('translation_domain')
                            ->defaultValue('AxiomaPageBundle')
                        ->end()
                        ->scalarNode('translation_field_alias')
                            ->defaultValue('a2lix_translations_gedmo')
                            ->info(
                                'Translation form type alias, which is used by FormMapper to map the translation fields. ' .
                                'This property is ignored, if "i18n" is turned off.'
                            )
                        ->end()
                        ->booleanNode('show_seo_fields')
                            ->defaultTrue()
                        ->end()
                        ->scalarNode('group')
                            ->defaultValue('Контент')
                        ->end()
                        ->scalarNode('label')
                            ->defaultValue('Текстовые страницы')
                        ->end()
                    ->end()
                ->end()
            ->end();

        return $treeBuilder;
    }
}
