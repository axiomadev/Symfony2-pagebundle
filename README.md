Axioma Page Bundle
======================

Add text pages for your project

Features
-------------

- Adds fully functional section to the SonataAdmin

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
7  Enable translations for pages
8. (Optionally) Disable Seo info tab for page add/edit form
9. (Optionally) Change group,label for sonata dashboard

***

#### 1. Add line to the block "require":

```yaml
"axioma/page-bundle": "dev-master-i18n"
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
new Axioma\PageBundle\PageBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:install web --symlink
```

#### 6.Update your database schema

```bash
php app/console doctrine:schema:update --force
```

#### 7. Add to your config.yml

```yaml
a2lix_translation_form:
    locales: [ru, en] # pass here all locales you need
    default_required: false
    manager_registry: doctrine
    templating: "A2lixTranslationFormBundle::default.html.twig"
```

#### 8. (Optionally) Add parameter to your services.yml

```yaml
axioma.page.admin.show_seo_fields: false
```

#### 9. (Optionally) Add parameter to your services.yml

```yaml
axioma.translation.admin.group: 'Services'
axioma.translation.admin.label: 'Text Pages'
```

-------------
a2lix validation and sluggable
-------------
You can use validation (NotBlank, UniqSlug) and sluggable function for Page entity translatable fields, see below:

#### 1. Use next namespaces in entity:

```php
use Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation;
use Axioma\AdminBundle\Validator\Constraints as AxiomaAssert;
```

#### 2. Add @AxiomaAssert\Translatable annotation to your entity:

```php
/**
 * @ORM\Entity()
 * @ORM\Table(name="pages")
 * @Gedmo\TranslationEntity(class="\Axioma\AdminBundle\Entity\Translations\PageTranslation")
 * @AxiomaAssert\Translatable
 */
class Page { ... }
```

#### 3. For your entity field use next annotations:
  - @TranslatableFieldAnnotation(notNull=true) if you want to check field for emptiness (like doctrine NotBlank() validation)

    ```php
    /**
     * @TranslatableFieldAnnotation(notNull=true)
     * @Gedmo\Translatable
     * @ORM\Column(type="text", nullable=true)
     */
    protected $content;
    ```

  - @TranslatableFieldAnnotation(uniqSlug=true) if you want to check slug field for uniqueness

    ```php
    /**
     * @TranslatableFieldAnnotation(uniqSlug=true)
     * @ORM\Column(type="string", length=255, nullable=true)
     * @Gedmo\Translatable
     * @Gedmo\Slug(fields={"title"})
     */
    protected $slug;
    ```


How to load fixtures
---------

File LoadPage.php, located in FixtureExample folder, is an example how to add new pages with translations


Twig Extension
---------

You can use {{ textpage(%keyword%)|raw }} in twig templates to render content of page.
Also, it's available to pass second boolean parameter (default=false) to get whole Page object ({{ textpage(%keyword%, true) }})