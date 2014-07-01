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
                'help' => 'Это поле представляет собой параметр URL: http://some-web-site.ru/page/{slug}.
                     <br> Если оставить пустым - сгенерируется автоматически'
            ))
            ->add('active', null, array(
                'label'    => 'Активно',
                'required' => false
            ))
            ->add('content', 'textarea', array(
                'required' => true,
                'attr'     => array('class' => 'tinymce')
            ));

        $showSeoFields = $this->getConfigurationPool()->getContainer()->getParameter('axioma_page.admin.show_seo_fields');

        if ($showSeoFields) {
            $formMapper->with('SEO информация', array(
                'description' => 'Данный раздел для <a href="http://en.wikipedia.org/wiki/SEO">SEO</a> оптимизации.',
                'required'    => false
            ))
                ->add('seoTitle', null, array(
                    'label' => 'Название (тег <title>)',
                    'help'  => 'Перечисляются через запятую: <i>key1, key2, key3</i>'
                ))
                ->add('seoKeywords', null, array(
                    'label' => 'Ключевые слова',
                    'help'  => 'Перечисляются через запятую: <i>key1, key2, key3</i>'
                ))
                ->add('seoDescription', null, array(
                    'label'    => 'Описание',
                    'required' => false
                ))
            ->end();
        }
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
            ->add('active', null, array(
                'label'    => 'Активно',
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
            ->add('slug', null, array(
                'label' => 'Адрес в URL'
            ))
            ->add('title', null, array(
                'label' => 'Название',
            ))
            ->add('active', null, array(
                'label' => 'Активно',
            ));
    }
}