<?php

namespace Axioma\PageBundle\Admin;

use Doctrine\ORM\QueryBuilder;
use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;

/**
 * Class PageAdmin
 * @package Axioma\PageBundle\Admin
 */
class PageAdmin extends Admin
{
    /**
     * @var string
     */
    protected $baseRouteName = 'page';

    /**
     * @var string
     */
    protected $baseRoutePattern = 'page';

    /**
     * @var bool
     */
    protected $i18nSupport = false;


    /**
     * @return array
     */
    public function getExportFormats()
    {
        return array();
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

        $formMapper->add('keyword', 'text', array(
            'required' => true,
            'help'     => 'keyword_help'
        ));

        if ($this->i18nSupport) {
            $transField = $container->getParameter('axioma.page.admin.translation_field_alias');
            $transClass = $container->getParameter('axioma.page.class.entity');

            $formMapper->add('translations', $transField, array(
                'required'           => true,
                'translatable_class' => $transClass,
                'fields'             => $this->getI18nFields($showSeoFields)
            ));
        } else {
            $formMapper
                ->add('title', null, array('required' => true))
                ->add('content', 'textarea', array(
                    'required' => true,
                    'attr'     => array('class' => 'tinymce')
                ))
                ->with('SEO information', array(
                    'description' => '<a href="http://en.wikipedia.org/wiki/SEO">SEO</a> optimization.',
                    'required'    => false
                ))
                    ->add('seoTitle', null)
                    ->add('seoKeywords', null, array(
                        'help' => 'seo_keywords_help'
                    ))
                    ->add('seoDescription', null, array(
                        'required' => false
                    ))
                ->end();
        }

        $formMapper
            ->add('slug', null, array(
                'help' => 'slug_help'
            ))
            ->add('active', null, array(
                'required' => false
            ));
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
            ->add('active', null, array(
                'sortable' => false,
                'editable' => true
            ))
            ->add(
                '_action',
                'actions',
                array(
                    'actions' => array(
                        'edit'   => array(),
                        'delete' => array(),
                    )
                )
            );
    }

    /**
     * {@inheritdoc}
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add('slug', null)
            ->add('title', 'doctrine_orm_callback', array(
                'callback' => array($this, 'getTitleFilter')
            ))
            ->add('active', null);
    }

    /**
     * Gets I18N fields for FormMapper.
     *
     * @param bool $showSeoFields
     *
     * @return array
     */
    protected function getI18nFields($showSeoFields = false)
    {
        $i18nFields = array(
            'title'   => array(
                'field_type' => 'text',
                'label'      => 'Title'
            ),
            'content' => array(
                'field_type' => 'textarea',
                'label'      => 'Content',
                'attr'       => array(
                    'class'      => 'tinymce',
                    'data-theme' => 'advanced'
                )
            )
        );

        if ($showSeoFields) {
            $i18nFields = $i18nFields + array(
                    'seoTitle'       => array(
                        'required' => false,
                        'label'    => 'SeoTitle'
                    ),
                    'seoKeywords'    => array(
                        'required' => false,
                        'label'    => 'SeoKeywords'
                    ),
                    'seoDescription' => array(
                        'required' => false,
                        'label'    => 'SeoDescription'
                    )
                );
        }

        return $i18nFields;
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
                ->setParameters(array('titleField' => 'title', 'value' => '%' . $value['value'] . '%'));
        }
    }
}