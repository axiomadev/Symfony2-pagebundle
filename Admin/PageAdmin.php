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
            ->add('title', 'i18n_tabs', array('required' => true))
            ->add(
                'slug',
                null,
                array(
                    'help' => 'Это поле представляет собой параметр URL: http://audar-info.ru/page/{slug}.
                     <br> Если оставить пустым - сгенерируется автоматически'
                )
            )
            ->add(
                'content',
                'i18n_tabs',
                array(
                    'required' => true,
                    'attr' => array('class' => 'tinymce'),
                    'type' => 'textarea',
                    'options' => array(
                        'attr' => array(
                            'class' => 'tinymce'
                        )
                    ) 
                )
            )
            ->with(
                'SEO информация',
                array('description' => 'Данный раздел для <a href="http://en.wikipedia.org/wiki/SEO">SEO</a> оптимизации.')
            )
            ->add(
                'seo_keywords',
                'i18n_tabs',
                array('help' => 'Перечисляются через запятую: <i>key1, key2, key3</i>')
            )
            ->add('seo_description', 'i18n_tabs', array(
                'label' => 'Описание',
                'options' => array(
                    'attr' => array(
                        'class' => 'tinymce'
                    )
                )
            ))
            ->end();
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
            ->add('title');
    }
}
