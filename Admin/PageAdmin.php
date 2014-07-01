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
        $showSeoFields = $this->getConfigurationPool()->getContainer()->getParameter('axioma.page.admin.show_seo_fields');
        $transField = $this->getConfigurationPool()->getContainer()->getParameter('axioma.page.admin.translation_field_alias');

        $formMapper->add('keyword', 'text', array(
            'required' => true,
            'help'     => 'Это системное поле для разработчика.'
        ));

        if ($this->i18nSupport) {
            $formMapper->add('translations', $transField, array(
                'required'           => true,
                'translatable_class' => 'Axioma\PageBundle\Entity\Page',
                'fields'             => $this->getI18nFields($showSeoFields),
                'label'              => 'Переводимые значения'
            ));
        } else {
            $formMapper
                ->add('title', null, array('required' => true))
                ->add('content', 'textarea', array(
                    'required' => true,
                    'attr'     => array('class' => 'tinymce')
                ))
                ->with('SEO информация', array(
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

        $formMapper
            ->add('slug', null, array(
                'help' =>
                    'Это поле представляет собой параметр URL: http://some-web-site.ru/page/{slug}. ' .
                    '<br> Если оставить пустым - сгенерируется автоматически.'
            ))
            ->add('active', null, array(
                'label'    => 'Активно',
                'required' => false
            ));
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
            ->add('title', 'doctrine_orm_callback', array(
                'label'    => 'Название',
                'callback' => array($this, 'getTitleFilter')
            ))
            ->add('active', null, array(
                'label' => 'Активно',
            ));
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
                'label'      => 'Название'
            ),
            'content' => array(
                'field_type' => 'textarea',
                'label'      => 'Текст',
                'attr'       => array(
                    'class'      => 'tinymce',
                    'data-theme' => 'advanced'
                )
            )
        );

        if ($showSeoFields) {
            $i18nFields = $i18nFields + array(
                    'seoTitle'       => array(
                        'label'    => 'SEO название, <title>',
                        'required' => false,
                    ),
                    'seoKeywords'    => array(
                        'label'    => 'SEO ключевые слова',
                        'required' => false,
                    ),
                    'seoDescription' => array(
                        'label'    => 'SEO описание',
                        'required' => false,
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
                ->where('t.field = :titleField')
                ->andWhere('t.content LIKE :value')
                ->setParameters(array('titleField' => 'title', 'value' => '%' . $value['value'] . '%'));
        }
    }
}