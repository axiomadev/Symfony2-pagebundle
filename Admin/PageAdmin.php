<?php

namespace Axioma\PageBundle\Admin;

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
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add('keyword', 'text', array(
                'required' => true,
                'help'     => 'Это системное поле для разработчика.'
            ))
            ->add('title', 'text', array('required' => true))
            ->add('slug', null, array(
                'help' => 'Это поле представляет собой параметр URL: http://audar-info.ru/page/{slug}.
                     <br> Если оставить пустым - сгенерируется автоматически'
            ))
            ->add('content', 'textarea', array(
                'required' => true,
                'attr'     => array('class' => 'tinymce')
            ))
            ->with(
                'SEO информация',
                array(
                    'description' => 'Данный раздел для <a href="http://en.wikipedia.org/wiki/SEO">SEO</a> оптимизации.',
                    'required'    => false
                ))
            ->add('seo_keywords', null, array(
                'help' => 'Перечисляются через запятую: <i>key1, key2, key3</i>'
            ))
            ->add('seo_description', null, array('label' => 'Описание', 'required' => false))
            ->end();
    }

    /**
     * {@inheritdoc}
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
            ->add('slug')
            ->add('title');
    }
}