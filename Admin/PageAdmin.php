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
                'help'     => 'admin.Page.keywordHelp',
                'label'    => 'admin.Page.keyword'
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
                    'fields'             => $this->getI18nFields($showSeoFields),
                    'label'              => 'admin.Page.translations'
                ]
            );
        } else {
            $formMapper
                ->add(
                    'title',
                    null,
                    [
                        'required' => true,
                        'label'    => 'admin.Page.title'
                    ]
                )
                ->add(
                    'content',
                    'textarea',
                    [
                        'required' => true,
                        'attr'     => [
                            'class' => 'tinymce'
                        ],
                        'label' => 'admin.Page.content'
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
                    ->add('seoTitle', null, ['label' => 'admin.Page.seoTitle'])
                    ->add(
                        'seoKeywords',
                        null,
                        [
                            'help'  => 'admin.Page.seoKeywordsHelp',
                            'label' => 'admin.Page.seoKeywords'
                        ]
                    )
                    ->add(
                        'seoDescription',
                        null,
                        [
                            'required' => false,
                            'label'    => 'admin.Page.seoDescription'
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
                    'help'     => 'admin.Page.slugHelp',
                    'label'    => 'admin.Page.slug'
                ]
            )
            ->add(
                'active',
                null,
                [
                    'required' => false,
                    'label'    => 'admin.Page.active'
                ]
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('keyword', null, ['label' => 'admin.Page.keyword'])
            ->add('title', null, ['label' => 'admin.Page.title'])
            ->add('slug', null, ['label' => 'admin.Page.slug'])
            ->add(
                'active',
                null,
                [
                    'label' => 'admin.Page.active',
                    'sortable' => false,
                    'editable' => true
                ]
            )
            ->add(
                '_action',
                'actions',
                [
                    'label' => 'admin.Page.actions',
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
            ->add('slug', null, ['label' => 'admin.Page.slug'])
            ->add(
                'title',
                'doctrine_orm_callback',
                [
                    'callback' => [$this, 'getTitleFilter'],
                    'label' => 'admin.Page.title'
                ]
            )
            ->add('active', null, ['label' => 'admin.Page.active']);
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
                'label'      => 'admin.Page.title'
            ],
            'content' => [
                'required'   => true,
                'field_type' => 'textarea',
                'label'      => 'admin.Page.content',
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
                    'label'    => 'admin.Page.seoTitle'
                ],
                'seoKeywords'    => [
                    'required' => false,
                    'label'    => 'admin.Page.seoKeywords'
                ],
                'seoDescription' => [
                    'required' => false,
                    'label'    => 'admin.Page.seoDescription'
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