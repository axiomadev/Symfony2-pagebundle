Axioma Page Bundle
=====================
---------
Configuration
---------

# Include bundle in AppKernel.php:

...
new Axioma\PageBundle\PageBundle(),
...

# Add to config.yml:

a2lix_translation_form:
    locales: [ru, en] # pass here all locales you need
    default_required: false
    manager_registry: doctrine
    templating: "A2lixTranslationFormBundle::default.html.twig"


a2lix validation and sluggable
-------------
    You can use validation (NotBlank, UniqSlug) and sluggable function for Page entity translatable fields, see below:

    1. Your entity must have method getObjectVars():

        public function getObjectVars()
        {
            return get_object_vars($this);
        }

    2. Use next namespaces in entity:

    use Axioma\AdminBundle\Annotation\TranslatableFieldAnnotation;
    use Axioma\AdminBundle\Validator\Constraints as AxiomaAssert;

    3. Add @AxiomaAssert\Translatable annotation to your entity:

    /**
     * @ORM\Entity()
     * @ORM\Table(name="pages")
     * @Gedmo\TranslationEntity(class="\Axioma\AdminBundle\Entity\Translations\PageTranslation")
     * @AxiomaAssert\Translatable
     */
    class Page { ... }

    4. For your entity field use next annotations:
      - @TranslatableFieldAnnotation(notNull=true) if you want to check field for emptiness (like doctrine NotBlank() validation)

        /**
         * @TranslatableFieldAnnotation(notNull=true)
         * @Gedmo\Translatable
         * @ORM\Column(type="text", nullable=true)
         */
        protected $content;

      - @TranslatableFieldAnnotation(uniqSlug=true) if you want to check slug field for uniqueness

        /**
         * @TranslatableFieldAnnotation(uniqSlug=true)
         * @ORM\Column(type="string", length=255, nullable=true)
         * @Gedmo\Translatable
         * @Gedmo\Slug(fields={"title"})
         */
        protected $slug;

---------
How to load fixtures
---------

File LoadPage.php, located in FixtureExample folder, is an example how to add new pages with translations