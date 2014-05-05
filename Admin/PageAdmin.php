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
                    'fields' => array(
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
                    )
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
            ->add('slug')
            ->add('title')
            ->add('isActive');
    }
}
