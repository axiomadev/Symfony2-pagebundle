<?php

namespace Axioma\PageBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;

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
            ->with('General')
            ->add(
                'keyword',
                TextType::class,
                array(
                    'required' => true,
                    'help' => 'Это системное поле для разработчика.'
                )
            )
            ->add('title',
                TextType::class,
                array(
                    'required' => true
                )
            )
            ->add('slug',
                null,
                array(
                    'help' => 'Это поле представляет собой параметр URL: http://audar-info.ru/page/{slug}.
                     <br> Если оставить пустым - сгенерируется автоматически'
                )
            )
            ->add('content',
                TextareaType::class,
                array(
                    'required' => true,
                    'attr' => array('class' => 'tinymce')
                )
            )
            ->end();

        if ($this->getConfigurationPool()->getContainer()->getParameter('axioma.page.admin.show_seo_fields') == true) {
            $formMapper
                ->with('SEO информация',
                    array(
                        'description' => 'Данный раздел для <a href="http://en.wikipedia.org/wiki/SEO">SEO</a> оптимизации.',
                        'required' => false
                    )
                )
                ->add('seo_keywords',
                    null,
                    array(
                        'help' => 'Перечисляются через запятую: <i>key1, key2, key3</i>'
                    )
                )
                ->add('seo_description',
                    null,
                    array(
                        'label' => 'Описание',
                        'required' => false
                    )
                )
                ->end();
        }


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
