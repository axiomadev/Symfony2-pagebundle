<?php

namespace Axioma\PageBundle\Admin;

use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Sonata\AdminBundle\Admin\AbstractAdmin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class PageAdmin extends AbstractAdmin
{
    protected bool $showSeoFields;

    public function __construct(bool $showSeoFields = false)
    {
        $this->showSeoFields = $showSeoFields;
        parent::__construct();
    }

    public function getExportFormats(): array
    {
        return [];
    }

    public function getIcon(): string
    {
        return 'bundles/page/icons/generic.png';
    }

    protected function generateBaseRoutePattern(bool $isChildAdmin = false): string
    {
        return 'page';
    }

    protected function generateBaseRouteName(bool $isChildAdmin = false): string
    {
        return 'page';
    }

    protected function configureFormFields(FormMapper $form): void
    {
        $form
            ->with('general', [
                'label' => 'admin.page.tab.general',
            ])
            ->add(
                'keyword',
                TextType::class,
                [
                    'label' => 'admin.page.keyword',
                    'required' => true,
                    'help' => 'admin.page.keyword.help',
                ]
            )
            ->add(
                'title',
                TextType::class,
                [
                    'label' => 'admin.page.title',
                    'required' => true,
                ]
            )
            ->add(
                'slug',
                null,
                [
                    'label' => 'admin.page.slug',
                    'help' => 'admin.page.slug.help',
                    'help_html' => true,
                ]
            )
            ->add(
                'content',
                CKEditorType::class,
                [
                    'label' => 'admin.page.content',
                    'required' => true,
                ]
            )
            ->end();

        if ($this->showSeoFields) {
            $form
                ->with(
                    'seo',
                    [
                        'label' => 'admin.page.tab.seo',
                        'description' => 'admin.page.tab.seo.description',
                        'required' => false,
                    ]
                )
                ->add(
                    'seo_keywords',
                    null,
                    [
                        'label' => 'admin.page.seo_keywords',
                        'help' => 'admin.page.seo_keywords.help',
                        'help_html' => true,
                    ]
                )
                ->add(
                    'seo_description',
                    null,
                    [
                        'label' => 'admin.page.seo_description',
                        'required' => false,
                    ]
                )
                ->end();
        }
    }

    protected function configureListFields(ListMapper $list): void
    {
        $list
            ->add('keyword', null, ['label' => 'admin.page.keyword'])
            ->add('title', null, ['label' => 'admin.page.title'])
            ->add('slug', null, ['label' => 'admin.page.slug'])
            ->add(
                '_action',
                'actions',
                [
                    'label' => 'admin.page.actions',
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
            ->add('slug', null, [
                'label' => 'admin.page.slug',
            ])
            ->add('title', null, [
                'label' => 'admin.page.title',
            ]);
    }
}
