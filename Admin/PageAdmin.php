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
        $useTabs = $container->getParameter('axioma.page.admin.use_tabs');

        if ($this->i18nSupport) {

            $transField = $container->getParameter('axioma.page.admin.translation_field_alias');
            $transClass = $container->getParameter('axioma.page.class.entity');

            if ($useTabs) {
                $formMapper
                    ->with('admin.page.tabGeneral', ['tab' => true])
                    ->with('');
            } else {
                $formMapper->with('admin.page.tabGeneral', ['class' => 'col-md-8']);
            }

            $formMapper->add(
                'translations',
                $transField,
                [
                    'translatable_class' => $transClass,
                    'fields'             => $this->getI18nFields($showSeoFields),
                    'label'              => 'admin.page.translations'
                ]
            );

            if ($useTabs) {
                $formMapper->end();
            }
            $formMapper->end();

        } else {

            if ($useTabs) {
                $formMapper
                    ->with('admin.page.tabGeneral', ['tab' => true])
                    ->with('');
            } else {
                $formMapper->with('admin.page.tabGeneral', ['class' => 'col-md-8']);
            }

            $formMapper->add(
                'title',
                null,
                [
                    'required' => true,
                    'label'    => 'admin.page.title'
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
                        'label'    => 'admin.page.content'
                    ]
                );

            if ($useTabs) {
                $formMapper->end();
            }
            $formMapper->end();
        }

        if ($useTabs) {
            $formMapper
                ->with('admin.page.tabOptions', ['tab' => true])
                ->with('');
        } else {
            $formMapper->with('admin.page.tabOptions', ['class' => 'col-md-4']);
        }

        $isUpdate = $this->getSubject()->getId();
        $formMapper
            ->add(
                'keyword',
                $isUpdate ? 'genemu_plain' : 'text',
                [
                    'required' => true,
                    'help'     => 'admin.page.keywordHelp',
                    'label'    => 'admin.page.keyword'
                ]
            )
            ->add(
                'slug',
                null,
                [
                    'required' => false,
                    'help'     => 'admin.page.slugHelp',
                    'label'    => 'admin.page.slug'
                ]
            )
            ->add(
                'active',
                null,
                [
                    'required' => false,
                    'label'    => 'admin.page.active'
                ]
            );

        if ($isUpdate) {

            $formatter = new \IntlDateFormatter(
                \Locale::getDefault(),
                \IntlDateFormatter::MEDIUM,
                \IntlDateFormatter::MEDIUM,
                date_default_timezone_get()
            );
            $formatter->setLenient(false);

            $formMapper
                ->add(
                    'createdAt',
                    'text',
                    [
                        'required' => false,
                        'disabled' => true,
                        'label'    => 'admin.page.createdAt',
                        'data'     => $formatter->format($this->getSubject()->getCreatedAt())
                    ]
                )
                ->add(
                    'updatedAt',
                    'text',
                    [
                        'required' => false,
                        'disabled' => true,
                        'label'    => 'admin.page.updatedAt',
                        'data'     => $formatter->format($this->getSubject()->getUpdatedAt())
                    ]
                );
        }

        if ($useTabs) {
            $formMapper->end();
        }
        $formMapper->end();

        if ($showSeoFields && !$this->i18nSupport) {

            if ($useTabs) {
                $formMapper
                    ->with('admin.page.tabSeo', ['tab' => true])
                    ->with(
                        '',
                        [
                            'description' => $this->trans('admin.page.seoHelp'),
                            'required'    => false
                        ]
                    );
            } else {
                $formMapper->with(
                    'admin.page.tabSeo',
                    [
                        'class'       => 'col-md-8',
                        'description' => $this->trans('admin.page.seoHelp'),
                        'required'    => false
                    ]
                );
            }

            $formMapper->add('seoTitle', null, ['label' => 'admin.page.seoTitle'])
                ->add(
                    'seoKeywords',
                    null,
                    [
                        'help'  => 'admin.page.seoKeywordsHelp',
                        'label' => 'admin.page.seoKeywords'
                    ]
                )
                ->add(
                    'seoDescription',
                    null,
                    [
                        'required' => false,
                        'label'    => 'admin.page.seoDescription'
                    ]
                );

            if ($useTabs) {
                $formMapper->end();
            }
            $formMapper->end();

        }

    }

    /**
     * {@inheritdoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('keyword', null, ['label' => 'admin.page.keyword'])
            ->add('title', null, ['label' => 'admin.page.title'])
            ->add('slug', null, ['label' => 'admin.page.slug'])
            ->add(
                'active',
                null,
                [
                    'label'    => 'admin.page.active',
                    'editable' => true
                ]
            )
            ->add(
                'updatedAt',
                null,
                [
                    'label' => 'admin.page.updatedAt',
                    'pattern' => 'd MMMM y HH:mm:ss'
                ]
            )
            ->add(
                '_action',
                'actions',
                [
                    'label'   => 'admin.page.actions',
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
        $datagridMapper->add('slug', null, ['label' => 'admin.page.slug']);

        if ($this->i18nSupport) {

            $datagridMapper->add(
                'title',
                'doctrine_orm_callback',
                [
                    'callback' => [$this, 'getTitleFilter'],
                    'label'    => 'admin.page.title'
                ]
            );

        } else {
            $datagridMapper->add('title', null, ['label' => 'admin.page.title']);
        }

        $datagridMapper->add('active', null, ['label' => 'admin.page.active']);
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
                'label'      => 'admin.page.title'
            ],
            'content' => [
                'required'   => true,
                'field_type' => 'textarea',
                'label'      => 'admin.page.content',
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
                    'label'    => 'admin.page.seoTitle'
                ],
                'seoKeywords'    => [
                    'required' => false,
                    'label'    => 'admin.page.seoKeywords'
                ],
                'seoDescription' => [
                    'required' => false,
                    'label'    => 'admin.page.seoDescription'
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