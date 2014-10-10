Axioma Page Bundle
======================

Add text pages for your project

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
4. Enable the Bundle
5. Install assets
6. Update your database schema
7. Enable required behaviours
8. (Optionally) Configure bundle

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

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\PageBundle\AxiomaPageBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 6. Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 7. Enable required behaviours in config.yml
You need to enable sluggable behaviour. If you use i18n support, you need to enable also translatable behaviour.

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

#### 8. (Optionally) Configure bundle,
You can make it in two ways:

#### a. Via global parameter scope (parameters.yml):

```yml
axioma.page.i18n: false
axioma.page.class.entity: Axioma\PageBundle\Entity\Page
axioma.page.class.admin: Axioma\PageBundle\Admin\PageAdmin
axioma.page.admin.show_seo_fields: false
axioma.page.admin.translation_field_alias: a2lix_translations_gedmo
axioma.page.admin.group: 'Services'
axioma.page.admin.label: 'Text Pages'
```

#### b. Via bundle configuration (config.yml). It is preferable and more cleaner way:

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

### Toggle SEO fields display.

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
At first you should enable translatable behaviour in config.yml (see Installation, step 7).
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

### Bundle extending and class override.

As you can see in the %bundle-dir%/Resources/config/services.yml,
the admin class and entity in the admin service definition are kept in parameters, as well as admin group/label.
You can override these values in two ways:

#### 1. Via global parameter scope:
```yaml
parameters:
    # ... your parameters ...

    axioma_page.class.entity: YourNamespace\YourBundle\Entity\Page
    # Other %parameters% from bundle's services.yml.
```
#### 2. Via bundle configuration (preferable and more cleaner way):
```yaml
page:
    class:
        entity: YourNamespace\YourBundle\Entity\Page
        admin: YourNamespace\YourBundle\Admin\PageAdmin
        # Other options. For full list see link below.
```

If you go with the second choice (via bundle configuration), you should get familiar with [complete configuration options](http://lab.axioma.lv/symfony2/pagebundle/wikis/complete-configuration-options).

### Important note.
If you override the entity and NOT override the admin class, it is highly recommended for you to implement PageInterface in your entity class,
otherwise you can catch an exception because of bundle's native admin class may contain some of the fields, which are not presented in your entity class.


If you are using a custom Page entity (which extends PageBundle\BasePage), it is required to implement the PageInterface.
If you want to use a custom translation entity (PageTranslation), the following should do the work:

Page entity:
```
/**
 * ... PHPDoc ...
 * @Gedmo\TranslationEntity(class="YourCustom\PageTranslation")
 */
class Page extends BasePage implements PageInterface
{
    ....

    /**
     * @ORM\OneToMany(
     *      targetEntity="YourCustom\PageTranslation",
     *      mappedBy="object",
     *      cascade={"persist", "remove"}
     * )
     */
    protected $translations;

    ....
}
```

Also, if your custom Page entity extends PageBundle\BasePage MappedSuperclass,
it is required for your custom PageTranslation entity to implement the PageTranslationInterface.
