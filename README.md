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

Requirements
-------------

Bundle works correctly on symfony 2.3 and sonata 2.2. This is a list or requirements:
#### for symfony:
```yaml
"php": ">=5.3.3",
"symfony/symfony": ">=2.3",
"doctrine/orm": "~2.2,>=2.2.3",
"doctrine/doctrine-bundle": "~1.2",
"twig/extensions": "~1.0",
"symfony/assetic-bundle": "~2.3",
"symfony/swiftmailer-bundle": "~2.3",
"symfony/monolog-bundle": "~2.3",
"sensio/distribution-bundle": "~2.3",
"sensio/framework-extra-bundle": ">=2",
"sensio/generator-bundle": "~2.3",
"incenteev/composer-parameter-handler": "~2.0",
```

#### for sonata:
```yaml
"sonata-project/admin-bundle": "2.2.*@dev",
"sonata-project/doctrine-orm-admin-bundle": "2.2.*@dev",
"sonata-project/intl-bundle": "2.2.*@dev",
"sonata-project/cache-bundle": "2.2.*@dev",
"sonata-project/block-bundle": "2.2.*@dev",
"sonata-project/jquery-bundle": "1.8.3",
"sonata-project/doctrine-extensions": "1.0.0",
"sonata-project/user-bundle": "2.2.*@dev",
"sonata-project/easy-extends-bundle": "2.1.*@dev",
"sonata-project/exporter": "1.3.*",
```

Features
-------------
- Adds fully functional section to the SonataAdmin

Complete configuration options
-------------
[Click here to go the WIKI page](http://lab.axioma.lv/symfony2/pagebundle/wikis/complete-configuration-options)

Preview
-------------
![Page Bundle](http://i.imgur.com/b9ti9dy.png)

Installation
-------------
1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download PageBundle via composer
4. Configure required AdminBundle
5. Enable bundle
6. Install assets
7. Update your database schema
8. Add required configuration
9. Add optional configuration

***

#### 1. Add line to the block "require":

```yaml
"axioma/page-bundle": "1.1.*"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/page-bundle
```

#### 4. Configure required AdminBundle

To work correctly PageBundle requires [http://lab.axioma.lv/symfony2/adminbundle/tree/master](AdminBundle).
Before you can proceed further, you need to configure AdminBundle. Required information is located [http://lab.axioma.lv/symfony2/adminbundle/tree/master#configuration](here). 

#### 5. Enable bundle in AppKernel.php

```php
new Axioma\PageBundle\AxiomaPageBundle(),
```

#### 6. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 7. Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 8. Add required configuration in config.yml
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

# for i18n support only
a2lix_translation_form:
    locales: [en, ru]
```

It is minimal required configuration for a2lix translation bundle.
For full configuration options see [http://a2lix.fr/bundles/translation-form/1.4.html#bundle-configuration](bundle's documentation).

#### 9. Add optional configuration
You can make it in two ways:

##### a. Via global parameter scope (parameters.yml):

```yml
axioma.page.i18n: false
axioma.page.class.entity: Axioma\PageBundle\Entity\Page
axioma.page.class.admin: Axioma\PageBundle\Admin\PageAdmin
axioma.page.admin.show_seo_fields: false
axioma.page.admin.translation_field_alias: a2lix_translations_gedmo
axioma.page.admin.group: 'Services'
axioma.page.admin.label: 'Text Pages'
```

##### b. Via bundle configuration (config.yml). It is preferable and more cleaner way:

```yml
axioma_page:
    i18n: true # I18N support for entity/admin classes
    class:
        entity: Axioma\PageBundle\Entity\Page # for entity overriding
        admin: Axioma\PageBundle\Admin\PageAdmin # for admin class overriding
    admin:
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
You can easily override these classes. Required steps:

#### 1. Configure bundle mapping to exclude unnecessary entities from table generation. In config.yml in doctrine section add mappings parameter:

```yaml
doctrine:
...........
    orm:
...........
        mappings:
            AxiomaPageBundle:
                type: annotation
                prefix: Axioma\PageBundle\Entity
                dir: "Entity/MappedSuperClass"
```

#### 2. You need to create Page entity (for i18n support also PageTranslation), here is an example code:

##### a. Without i18n support:

```php
#Page.php

namespace YourNS\YourBundle\Entity;

use Axioma\PageBundle\Entity\MappedSuperclass\BasePage as BasePage;
use Axioma\PageBundle\Entity\PageInterface;
use Doctrine\ORM\Mapping AS ORM;

/**
 * Page entity
 *
 * @ORM\Entity
 * @ORM\Table(name="pages")
 */

class Page extends BasePage implements PageInterface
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

##### b. With i18n support

```php
#Page.php

namespace YourNS\YourBundle\Entity;

use Axioma\PageBundle\Entity\MappedSuperclass\BasePage as BasePage;
use Axioma\PageBundle\Entity\PageInterface;
use Doctrine\ORM\Mapping AS ORM;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * Page entity
 *
 * @ORM\Entity
 * @ORM\Table(name="pages")
 * @Axioma\AdminBundle\Validator\Constraints\Translatable
 * @Gedmo\Mapping\Annotation\TranslationEntity(class="YourNS\YourBundle\Entity\PageTranslation")
 */

class Page extends BasePage implements PageInterface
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

#### 3. Change entity class in config. You can do it in two ways:

##### a. Via global parameter scope:

```yaml
parameters:
    # ... your parameters ...
    axioma.page.class.entity: YourNS\YourBundle\Entity\Page
    # Other %parameters% from bundle's services.yml.
```

##### b. Via bundle configuration (preferable and more cleaner way):

```yaml
axioma_page:
    class:
        entity: YourNamespace\YourBundle\Entity\Page
```

#### 4. Clear cache and make schema update.
