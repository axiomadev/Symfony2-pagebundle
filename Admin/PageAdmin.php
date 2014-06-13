<?php

namespace Axioma\PageBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;

class PageAdmin extends Admin
{
    protected $baseRouteName = 'page';
    protected $baseRoutePattern = 'page';

    public function getExportFormats()
    {
        return array();
    }

    public function getIcon()
    {
        return 'bundles/page/icons/generic.png';
    }

    /**
     * @param \Sonata\AdminBundle\Form\FormMapper $formMapper
     *
     * @return void
     */
    protected function configureFormFields(FormMapper $formMapper)
    {

        $i18nFields = array(
            'title' => array(
                'field_type' => 'text',
            ),
            'slug' => array(
                'field_type' => 'text',
                'required' => false,
            ),
            'content' => array(
                'field_type' => 'textarea',
                'attr' => array('class' => 'tinymce')
            ),
            'seo_keywords' => array(
                'field_type' => 'text',
                'required' => false,
            ),
            'seo_description' => array(
                'field_type' => 'textarea',
                'required' => false,
            )
        );

        if ($this->getConfigurationPool()->getContainer()->getParameter('axioma.page.admin.show_seo_fields') == false) {
            $i18nFields['seo_keywords']['field_type'] = 'hidden';
            $i18nFields['seo_description']['field_type'] = 'hidden';
        }


        $formMapper
            ->add(
                'keyword',
                'text',
                array('required' => true, 'help' => 'Это системное поле для разработчика.')
            )
            ->add(
                'translations',
                'a2lix_translations_gedmo',
                array(
                    'required' => true,
                    'translatable_class' => 'Axioma\PageBundle\Entity\Page',
                    'fields' => $i18nFields
                )
            )
            ->add(
                'isActive',
                null,
                array(
                    'label' => 'Активно'
                )
            )
        ;
    }

    /**
     * @param \Sonata\AdminBundle\Datagrid\ListMapper $listMapper
     *
     * @return void
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('keyword', null, array('label' => 'Ключевое слово'))
            ->add('title', null, array('label' => 'Название'))
            ->add('slug', null, array('label' => 'Алиас'))
            ->add('isActive', null, array('label' => 'Активно', 'editable' => true))
            ->add(
                '_action',
                'actions',
                array(
                    'actions' => array(
                        'edit' => array(),
                        'delete' => array(),
                    )
                )
            );
    }

    /**
     * @param \Sonata\AdminBundle\Datagrid\DatagridMapper $datagridMapper
     *
     * @return void
     */
    protected function configureDatagridFilters(DatagridMapper $datagridMapper)
    {
        $datagridMapper
            ->add(
                'title',
                'doctrine_orm_callback',
                array(
                    'label' => 'Название',
                    'callback' => array($this, 'getTitleFilter')
                )
            )
            ->add(
                'slug',
                'doctrine_orm_callback',
                array(
                    'label' => 'Алиас',
                    'callback' => array($this, 'getSlugFilter')
                )
            )
            ->add(
                'isActive',
                null,
                array(
                    'label' => 'Активно'
                )
            );
    }

    public function getTitleFilter($queryBuilder, $alias, $field, $value)
    {
        if (!$value['value']) {
            return;
        }

        /**
         * @var $queryBuilder QueryBuilder
         */
        $queryBuilder
            ->leftJoin(sprintf('%s.translations', $alias),'t')
            ->where('t.field = :titleField')
            ->andWhere('t.content LIKE :value')
            ->setParameters(array('titleField' => 'title', 'value' => '%'.$value['value'].'%'))
        ;
    }

    public function getSlugFilter($queryBuilder, $alias, $field, $value)
    {
        if (!$value['value']) {
            return;
        }

        /**
         * @var $queryBuilder QueryBuilder
         */
        $queryBuilder
            ->leftJoin(sprintf('%s.translations', $alias),'s')
            ->where('s.field = :slugField')
            ->andWhere('s.content LIKE :value')
            ->setParameters(array('slugField' => 'slug', 'value' => '%'.$value['value'].'%'))
        ;
    }
}
