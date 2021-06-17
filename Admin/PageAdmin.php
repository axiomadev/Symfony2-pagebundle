<?php

namespace Axioma\PageBundle\Admin;

use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Psr\Container\ContainerInterface;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Form\FormMapper;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class PageAdmin extends AbstractAdmin
{
    protected $baseRouteName = 'page';
    protected $baseRoutePattern = 'page';
    private ContainerInterface $container;

    public function setContainer(ContainerInterface $container)
    {
        $this->container = $container;
    }

    public function getExportFormats(): array
    {
        return [];
    }

    public function getIcon()
    {
        return 'bundles/page/icons/generic.png';
    }

    protected function configureFormFields(FormMapper $formMapper): void
    {
        $showSeoFields = $this->container->getParameter('axioma.page.admin.show_seo_fields');

        $formMapper
            ->with('General')
            ->add(
                'keyword',
                TextType::class,
                [
                    'required' => true,
                    'help' => 'Это системное поле для разработчика.',
                ]
            )
            ->add(
                'title',
                TextType::class,
                [
                    'required' => true,
                ]
            )
            ->add(
                'slug',
                null,
                [
                    'help' => 'Это поле представляет собой параметр URL: http://audar-info.ru/page/{slug}.
                     <br> Если оставить пустым - сгенерируется автоматически',
                ]
            )
            ->add(
                'content',
                CKEditorType::class,
                [
                    'required' => true,
                ]
            )
            ->end();

        if ($showSeoFields) {
            $formMapper
                ->with(
                    'SEO информация',
                    [
                        'description' => 'Данный раздел для <a href="http://en.wikipedia.org/wiki/SEO">SEO</a> оптимизации.',
                        'required' => false,
                    ]
                )
                ->add(
                    'seo_keywords',
                    null,
                    [
                        'help' => 'Перечисляются через запятую: <i>key1, key2, key3</i>',
                    ]
                )
                ->add(
                    'seo_description',
                    null,
                    [
                        'label' => 'Описание',
                        'required' => false,
                    ]
                )
                ->end();
        }
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('keyword', null, array('label' => 'Ключевое слово'))
            ->add('title', null, array('label' => 'Название'))
            ->add('slug', null, array('label' => 'Алиас'))
            ->add(
                '_action',
                'actions',
                [
                    'actions' => [
                        'edit' => [],
                        'delete' => [],
                    ],
                ]
            );
    }

    protected function configureDatagridFilters(DatagridMapper $filter): void
    {
        $filter
            ->add('slug')
            ->add('title');
    }
}
