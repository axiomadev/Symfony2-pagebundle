<?php

namespace Axioma\PageBundle\Admin;

use Doctrine\ORM\QueryBuilder;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;

/**
 * Class PageAdmin
 *
 * @package Axioma\PageBundle\Admin
 */
class PageAdmin extends Admin
{
    /**
     * @var bool
     */
    protected $i18nSupport = false;


    /**
     * @return array
     */
    public function getExportFormats()
    {
        return [];
    }

    /**
     * @return string
     */
    public function getIcon()
    {
        return 'bundles/page/icons/generic.png';
    }

    /**
     * {@inheritdoc}
     */
    public function configure()
    {
        $container = $this->getConfigurationPool()->getContainer();

        $this->i18nSupport = $container->getParameter('axioma.page.i18n');
    }

    /**
     * {@inheritdoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $container = $this->getConfigurationPool()->getContainer();

        $showSeoFields = $container->getParameter('axioma.page.admin.show_seo_fields');

        $formMapper->add(
            'keyword',
            'text',
            [
                'required' => true,
                'help'     => 'keyword_help'
            ]
        );

        if ($this->i18nSupport) {
            $transField = $container->getParameter('axioma.page.admin.translation_field_alias');
            $transClass = $container->getParameter('axioma.page.class.entity');

            $formMapper->add(
                'translations',
                $transField,
                [
                    'translatable_class' => $transClass,
                    'fields'             => $this->getI18nFields($showSeoFields)
                ]
            );
        } else {
            $formMapper
                ->add('title', null, ['required' => true])
                ->add(
                    'content',
                    'textarea',
                    [
                        'required' => true,
                        'attr'     => ['class' => 'tinymce']
                    ]
                );

            if ($showSeoFields) {
                $formMapper->with(
                    'SEO information',
                    [
                        'description' => '<a href="http://en.wikipedia.org/wiki/SEO">SEO</a> optimization.',
                        'required'    => false
                    ]
                )
                    ->add('seoTitle', null)
                    ->add(
                        'seoKeywords',
                        null,
                        [
                            'help' => 'seo_keywords_help'
                        ]
                    )
                    ->add(
                        'seoDescription',
                        null,
                        [
                            'required' => false
                        ]
                    )
                    ->end();
            }
        }

        $formMapper
            ->add(
                'slug',
                null,
                [
                    'required' => false,
                    'help' => 'slug_help'
                ]
            )
            ->add(
                'active',
                null,
                [
                    'required' => false
                ]
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('keyword', null)
            ->add('title', null)
            ->add('slug', null)
            ->add(
                'active',
                null,
                [
                    'sortable' => false,
                    'editable' => true
                ]
            )
            ->add(
                '_action',
                'actions',
                [
                    'actions' => [
                        'edit'   => [],
                        'delete' => [],
                    ]
                ]
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add('slug', null)
            ->add(
                'title',
                'doctrine_orm_callback',
                [
                    'callback' => [$this, 'getTitleFilter']
                ]
            )
            ->add('active', null);
    }

    /**
     * Gets I18N fields for FormMapper.
     *
     * @param bool $showSeoFields
     *
     * @return array
     */
    protected function getI18nFields($showSeoFields = true)
    {
        $i18nFields = [
            'title'   => [
                'required'   => true,
                'field_type' => 'text',
                'label'      => 'Title'
            ],
            'content' => [
                'required'   => true,
                'field_type' => 'textarea',
                'label'      => 'Content',
                'attr'       => [
                    'class'      => 'tinymce',
                    'data-theme' => 'advanced'
                ]
            ]
        ];

        if ($showSeoFields) {
            $seoFields = [
                'seoTitle'       => [
                    'required' => false,
                    'label'    => 'SeoTitle'
                ],
                'seoKeywords'    => [
                    'required' => false,
                    'label'    => 'SeoKeywords'
                ],
                'seoDescription' => [
                    'required' => false,
                    'label'    => 'SeoDescription'
                ]
            ];
        } else {
            $seoFields = [
                'seoTitle'       => [
                    'field_type' => 'hidden',
                    'required'   => false,
                ],
                'seoKeywords'    => [
                    'field_type' => 'hidden',
                    'required'   => false,
                ],
                'seoDescription' => [
                    'field_type' => 'hidden',
                    'required'   => false,
                ]
            ];
        }

        return $i18nFields + $seoFields;
    }

    /**
     * Gets title filter.
     *
     * @param QueryBuilder $queryBuilder
     * @param string       $alias
     * @param string       $field
     * @param array        $value
     */
    public function getTitleFilter($queryBuilder, $alias, $field, $value)
    {
        if (!$value['value']) {
            return;
        }

        if ($this->i18nSupport) {
            $queryBuilder
                ->leftJoin(sprintf('%s.translations', $alias), 't')
                ->where(sprintf('%s.title LIKE :value', $alias))
                ->orWhere('t.field = :titleField AND t.content LIKE :value')
                ->setParameters(['titleField' => 'title', 'value' => '%' . $value['value'] . '%']);
        }
    }
}