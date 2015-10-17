Axioma Page Bundle
======================

Add text pages for your project.

Contents
-------------
* [Requirements](#requirements)
* [Features](#features)
* [Complete configuration options](#complete-configuration-options)
* [Preview](#preview)
* [Installation](#installation)
* [Usage](#usage)
* [Twig Extension](#twig-extension)
* [Toggle SEO fields display](#toggle-seo-fields-display)
* [I18N support](#i18n-support)
* [Bundle extending and class override](#bundle-extending-and-class-override)
* [List of translatable labels for overriding](#list-of-translatable-labels-for-overriding)

Requirements
-------------

The bundle works correctly on Symfony 2.3/Symfony 2.7 and SonataAdminBundle 2.3. **You must have working SonataAdminBundle to use this bundle.**

Features
-------------
- Adds fully functional section to the Sonata Admin dashboard

Complete configuration options
-------------
[Click here to go the WIKI page](http://lab.axioma.lv/symfony2/pagebundle/wikis/complete-configuration-options)

Preview
-------------
![Page Bundle](http://i.imgur.com/b9ti9dy.png)

Installation
-------------
1. Add bundle to your composer.json
2. And add axioma repository for all our bundles
3. Install the AxiomaPageBundle via composer
4. Enable the bundles in AppKernel.php
5. Add required configuration
6. Install new assets
7. Update your database schema
8. Add optional configuration

***

#### 1. Add these lines to the block "require":

```yaml
"axioma/page-bundle": "^2.0"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
"repositories": [
    {
        "type": "composer",
        "url": "http://packages.axioma.lv"
    }
]
```

#### 3. Run composer update

```bash
composer update axioma/page-bundle
```

#### 4. Enable the bundles in AppKernel.php

PageBundle relies on other bundles to implement some features. These bundles needed for AxiomaPageBundle to work:
* StofDoctrineExtensionsBundle
* GenemuFormBundle
* StfalconTinymceBundle
* A2lixTranslationFormBundle
* SonataAdminbundle and prerequisites

These bundles are automatically downloaded by composer as a dependency of AxiomaPageBundle.
However, you have to enable them in your AppKernel.php, and configure them manually. Don’t forget to enable AxiomaPageBundle too.
If a dependency is already enabled somewhere in your AppKernel.php, you don’t need to enable it again.

```php
new Stof\DoctrineExtensionsBundle\StofDoctrineExtensionsBundle(),
new Stfalcon\Bundle\TinymceBundle\StfalconTinymceBundle(),
new Genemu\Bundle\FormBundle\GenemuFormBundle(),
new A2lix\TranslationFormBundle\A2lixTranslationFormBundle(), # if you use i18n
new Axioma\PageBundle\AxiomaPageBundle(),
```

#### 5. Add required configuration in config.yml
##### a. StofDoctrineExtensionsBundle configuration
You need to enable gedmo sluggable behaviour.
If you use i18n support, you need to enable gedmo translatable behaviour and add a2lix configuration.

```yml
stof_doctrine_extensions:
.........
    orm:
        default:
.........
            sluggable:    true
.........
            translatable: true # for i18n support only
```

##### b. A2lixTranslationFormBundle configuration **for i18n support only**
```yml
a2lix_translation_form:
    locales: [en, ru]
```

It is minimal required configuration for a2lix translation bundle.
For full configuration options see [bundle's documentation](http://a2lix.fr/bundles/translation-form/1.4.html#bundle-configuration).

##### c. StfalconTinymceBundle configuration. For full configuration options see [bundle's documentation](https://github.com/stfalcon/TinymceBundle).
Add this block to config.yml:

```yml
stfalcon_tinymce:
   include_jquery: false
   tinymce_jquery: true
   selector: ".tinymce"
   base_url: "/" # this parameter may be included if you need to override the assets_base_urls for your template engine (to override a CDN base url)
   # Get current language from the parameters.ini
   language: %locale%
   # Custom buttons
   tinymce_buttons:
   theme:
       # Advanced theme with almost all enabled plugins
       simple:
            width: 668
            height: 330
            plugins:
                - "advlist autolink lists link image charmap print preview hr anchor pagebreak textcolor"
                - "searchreplace wordcount visualblocks visualchars code fullscreen"
                - "insertdatetime media nonbreaking save table contextmenu directionality emoticons template paste"
            toolbar1: "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image print preview media | forecolor backcolor | example textcolor"
            image_advtab: true
       # BBCode tag compatible theme (see http://www.bbcode.org/reference.php)
       bbcode:
            plugins: ["bbcode, code, link"]
            menubar: false
            toolbar1: "bold,italic,underline,undo,redo,link,unlink,removeformat,cleanup,code"
```

##### d. Sonata's layout customization for Genemu/Stfalcon bundles
Find *sonata_admin* block in config.yml and add 2 lines with new template path:

```yml
sonata_admin:
    templates:
        layout: AxiomaPageBundle::sonata_layout.html.twig
```

If you already use custom layout for Sonata, then add this parts in respective blocks:

```twig
{% block stylesheets %}
    {{ parent() }}
    {% if form is defined %}
        {{ form_stylesheet(form) }}
    {% endif %}
{% endblock %}
{% block javascripts %}
    {{ parent() }}
    {{ tinymce_init() }}
    {% if form is defined %}
        {{ form_javascript(form) }}
    {% endif %}
{% endblock %}
```

#### 6. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 7. Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 8. Add optional configuration
You can make it in two ways:

##### a. Via global parameter scope (parameters.yml):

```yml
axioma.page.i18n: false
axioma.page.class.entity: Axioma\PageBundle\Entity\Page
axioma.page.class.admin: Axioma\PageBundle\Admin\PageAdmin
axioma.page.admin.use_tabs: true
axioma.page.admin.show_seo_fields: true
axioma.page.admin.translation_field_alias: a2lix_translations_gedmo
axioma.page.admin.group: 'Services'
axioma.page.admin.label: 'Text Pages'
```

##### b. Via bundle configuration (config.yml). It is preferable and more cleaner way:

```yml
axioma_page:
    i18n: false # I18N support for entity/admin classes
    class:
        entity: Axioma\PageBundle\Entity\Page # for entity overriding
        admin: Axioma\PageBundle\Admin\PageAdmin # for admin class overriding
    admin:
        use_tabs: true # for displaying tabs in create/update form
        show_seo_fields: true # for displaying seo fields in admin form
        translation_field_alias: a2lix_translations_gedmo # Translation form type alias, which is used by FormMapper to map the translation fields. This property is ignored, if "i18n" is turned off.
        group: Контент # Sonata admin group title
        label: Текстовые страницы # Sonata admin label title
```

Usage
-------------

### Twig Extension

You can use {{ axioma_get_page(%keyword%)|raw }} in twig templates to render content of page.
Also, it's available to pass second boolean parameter (default=false) to get whole Page object ({{ axioma_get_page(%keyword%, true) }})

### Toggle SEO fields display

If you want to enable/disable display of SEO fields in admin class, you can control it via config.
You can do it in two ways:

#### a. In parameters.yml set axioma.page.admin.show_seo_fields to true/false:

```yaml
axioma.page.admin.show_seo_fields: true/false
```

#### b. In config.yml set show_seo_fields to true/false:

```yaml
axioma_page:
    admin:
        show_seo_fields: true/false
```

Then clear cache and that's it.

### Toggle tabs display

If you want to enable/disable display of tabs in create/update form, you can control it via config.
You can do it in two ways:

#### a. In parameters.yml set axioma.page.admin.use_tabs to true/false:

```yaml
axioma.page.admin.use_tabs: true/false
```

#### b. In config.yml set use_tabs to true/false:

```yaml
axioma_page:
    admin:
        use_tabs: true/false
```

Then clear cache and that's it.

### I18N support

The bundle support I18N functionality for entity and admin classes. By default it is turned off.
To turn on, you should do the following:

At first you should enable translatable behaviour in config.yml (see [Installation, step 7](#7-enable-required-behaviours-in-config-yml)).
Then you should change configuration parameter. You can do it in two ways:

#### a. In parameters.yml set axioma.page.i18n to true:

```yaml
axioma.page.i18n: true
```

#### b. In config.yml set i18n to true:

```yaml
axioma_page:
    i18n: true
```

Then clear cache and that's it.

### Bundle extending and class override

As you can see in the %bundle-dir%/Resources/config/services.yml,
the admin class and entity in the admin service definition are kept in parameters, as well as admin group/label.
You can easily override these classes.

#### Extending entity

##### 1. Configure bundle mapping to exclude unnecessary entities from table generation. In config.yml in doctrine section add mappings parameter:

```yaml
doctrine:
...........
    orm:
...........
        mappings:
            AxiomaPageBundle:
                type: annotation
                prefix: Axioma\PageBundle\Entity
                dir: "Entity/MappedSuperclass"
```

##### 2. You need to create Page entity (for i18n support also PageTranslation), here is an example code:

###### a. Without i18n support:

```php
#Page.php

namespace YourNS\YourBundle\Entity;

use Axioma\PageBundle\Entity\MappedSuperclass\BaseSimplePage;
use Axioma\PageBundle\Entity\PageInterface;
use Doctrine\ORM\Mapping AS ORM;

/**
 * Page entity
 *
 * @ORM\Entity
 * @ORM\Table(name="pages")
 */
class Page extends BaseSimplePage implements PageInterface
{
    /**
     * @var string
     *
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    protected $newField;

    public function getNewField()
    {
        return $this->newField;
    }

    /**
     * @param $e
     *
     * @return $this
     */
    public function setNewField($e)
    {
        $this->newField = $e;

        return $this;
    }
}
```

Note, that the entity must extend Axioma\PageBundle\Entity\MappedSuperclass\BaseSimplePage class.

###### b. With i18n support

```php
#Page.php

namespace YourNS\YourBundle\Entity;

use Axioma\PageBundle\Entity\MappedSuperclass\BaseTranslatablePage;
use Axioma\PageBundle\Entity\PageInterface;
use Doctrine\ORM\Mapping AS ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * Page entity
 *
 * @ORM\Entity
 * @ORM\Table(name="pages")
 * @Axioma\PageBundle\Validator\Constraints\Translatable
 * @Gedmo\Mapping\Annotation\TranslationEntity(class="YourNS\YourBundle\Entity\PageTranslation")
 */
class Page extends BaseTranslatablePage implements PageInterface
{
    /**
     * @var PageTranslation[]|ArrayCollection
     *
     * @ORM\OneToMany(
     *      targetEntity="YourNS\YourBundle\Entity\PageTranslation",
     *      mappedBy="object",
     *      cascade={"persist", "remove"}
     * )
     */
    protected $translations;

    /**
     * @var string
     *
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    protected $newField;

    public function getNewField()
    {
        return $this->newField;
    }

    /**
     * @param $e
     *
     * @return $this
     */
    public function setNewField($e)
    {
        $this->newField = $e;

        return $this;
    }
}
```

Note, that the entity must extend Axioma\PageBundle\Entity\MappedSuperclass\BaseTranslatablePage class.

```php
#PageTranslation.php

namespace YourNS\YourBundle\Entity;

use Axioma\PageBundle\Entity\PageTranslationInterface;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Translatable\Entity\MappedSuperclass\AbstractPersonalTranslation;

/**
 * @ORM\Entity
 * @ORM\Table(name="pages_translation",
 *      uniqueConstraints={@ORM\UniqueConstraint(name="translation_unique_idx", columns={
 *          "locale", "object_id", "field"
 *      })}
 * )
 */
class PageTranslation extends AbstractPersonalTranslation implements PageTranslationInterface
{
    /**
     * @ORM\ManyToOne(targetEntity="YourNS\YourBundle\Entity\Page", inversedBy="translations")
     * @ORM\JoinColumn(name="object_id", referencedColumnName="id", onDelete="CASCADE", nullable=false)
     */
    protected $object;
}
```

##### 3. Change entity class in config. You can do it in two ways:

###### a. Via global parameter scope:

```yaml
parameters:
    # ... your parameters ...
    axioma.page.class.entity: YourNS\YourBundle\Entity\Page
    # Other %parameters% from bundle's services.yml.
```

###### b. Via bundle configuration (preferable and more cleaner way):

```yaml
axioma_page:
    class:
        entity: YourNamespace\YourBundle\Entity\Page
```

##### 4. Clear cache and make schema update.

#### Extending admin class

##### 1. You need to create Admin class here is an example code:

```php
#PageAdmin.php

namespace YourNS\YourBundle\Admin;

use Sonata\AdminBundle\Form\FormMapper;

/**
 * Class PageAdmin
 *
 * @package YourNS\YourBundle\Admin
 */
class PageAdmin extends \Axioma\PageBundle\Admin\PageAdmin
{
    protected function configureFormFields(FormMapper $formMapper)
    {
        parent::configureFormFields($formMapper);

        // Your customization goes here
    }

    // Other method may be overrided for customization
}

```

##### 3. Change admin class in config. You can do it in two ways:

###### a. Via global parameter scope:

```yaml
parameters:
    # ... your parameters ...
    axioma.page.class.admin: YourNS\YourBundle\Admin\PageAdmin
    # Other %parameters% from bundle's services.yml.
```

###### b. Via bundle configuration (preferable and more cleaner way):

```yaml
axioma_page:
    class:
        admin: YourNamespace\YourBundle\Admin\PageAdmin
```

##### 4. Clear cache.

### List of translatable labels for overriding

#### Domain "messages" (messages.en.yml)
* 'Page List': 'List of text pages'
* admin.page.tabGeneral: 'General'
* admin.page.tabSeo: 'SEO information'
* admin.page.tabOptions: 'Options'
* admin.page.keyword: 'Keyword'
* admin.page.translations: 'Translatable values'
* admin.page.slug: 'URL slug'
* admin.page.active: 'Active'
* admin.page.title: 'Title'
* admin.page.content: 'Content'
* admin.page.seoHelp: '<a href="http://en.wikipedia.org/wiki/SEO">SEO</a> optimization.'
* admin.page.seoTitle: 'SEO title'
* admin.page.seoKeywords: 'SEO keywords'
* admin.page.seoDescription: 'SEO description'
* admin.page.keywordHelp: 'This is system field and used by developer.'
* admin.page.slugHelp: 'This field stands for URL parameter: http://some-web-site.ru/page/{slug}.<br>The value of this field will be generated automatically, if you leave it empty.'
* admin.page.seoKeywordsHelp: 'Separated with a comma: <i>key1, key2, key3</i>'
* admin.page.actions: 'Actions'

#### Domain "validators" (validators.en.yml)
* admin.page.keywordError: 'Keyword should contain only lowercase alphanumeric characters, "_" or "-"'
