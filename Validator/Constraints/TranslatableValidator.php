<?php

namespace Axioma\PageBundle\Validator\Constraints;

use Axioma\PageBundle\EventListener\GenerateSlugForTranslations;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\NonUniqueResultException;
use Symfony\Component\Translation\TranslatorInterface;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Doctrine\Common\Annotations\AnnotationReader;
use ReflectionProperty;
use Axioma\PageBundle\Annotation\TranslatableField;
use Gedmo\Mapping\Annotation\Slug as Slug;

class TranslatableValidator extends ConstraintValidator
{
    /**
     * @var EntityManager
     */
    private $em;

    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * Slug Source Field
     *
     * @var
     */
    protected $slugSourceField;

    /**
     * Flag Uniq slug
     *
     * @var bool
     */
    protected $uniqueSlug;

    /**
     * Error Count
     *
     * @var int
     */
    protected $error;

    /**
     * @var array Error Fileds, locales
     */
    protected $errorField = [];

    /**
     * @param EntityManager       $em
     * @param TranslatorInterface $translator
     */
    public function __construct(EntityManager $em, TranslatorInterface $translator)
    {
        $this->em = $em;
        $this->translator = $translator;
        $this->error = (int) 0;
    }

    /**
     * {@inheritDoc}
     */
    public function validate($entity, Constraint $constraint)
    {
        //Define Annotation Reader
        $reader = new AnnotationReader();
        $properties = $this->em->getClassMetadata(get_class($entity))->getFieldNames();

        $className = explode('\\', get_class($entity));
        $className = end($className);

        foreach ($properties as $property) {

            //Read Fetch Annotations, get TranslatableField if exists
            foreach ($reader->getPropertyAnnotations(new ReflectionProperty(get_class($entity), $property)) as $annotation) {
                if ($annotation instanceof TranslatableField) {
                    if ($annotation->notNull) {
                        foreach ($entity->getTranslations() as $translations) {
                            if ($translations->getField() === $property && !$translations->getContent()) {
                                $this->error++;
                                $this->errorField[] = ['locale' => $translations->getLocale(), 'field' => $property];
                            }
                        }
                    }
                    // Check if Slug must be uniq
                    if ($annotation->uniqueSlug) {
                        $this->uniqueSlug = true;
                    }

                }
                // Get Slug source field
                if ($annotation instanceof Slug) {
                    $slugField = $annotation->fields;
                    $this->slugSourceField = $slugField[0];
                }
            }
        }

        if ($this->uniqueSlug && $this->slugSourceField) {
            $this->checkUniqueSlug($entity, $constraint);
        }

        // If got errors add message
        if ($this->error > 0) {
            foreach (($this->errorField) as $value) {
                $toTrans = 'admin.' . lcfirst($className) . '.' . $value['field'];
                $transFieldName = $this->translator->trans($toTrans);

                $this->context->addViolationAt(
                    $value['field'],
                    $constraint->notNullMessage,
                    [
                        '%transFieldName%' => $transFieldName,
                        '%locale%'         => $value['locale'],
                    ]
                );
            }
        }

    }

    /**
     * Check if slug exists
     * If slug null function generate slug form sourceField, and check if slug exists
     *
     * @param $entity
     * @param $constraint
     */
    protected function checkUniqueSlug($entity, $constraint)
    {
        foreach ($entity->getTranslations() as $translation) {
            if ($translation->getField() == 'slug') {
                $slug[$translation->getLocale()] = $translation->getContent();

            }
        }

        foreach ($slug as $locale => $content) {
            $entityRepository = $this->em->getRepository(get_class($entity));
            if ($content === null) {
                $slugContent = GenerateSlugForTranslations::transliteration(
                    GenerateSlugForTranslations::getTitleForSlug(
                        $entity->getTranslations(),
                        $locale,
                        $this->slugSourceField
                    )
                );

                if ($this->getSlug($entityRepository, $slugContent, 'slug', $entity->getId(), $locale)) {
                    $this->context->addViolation(
                        $constraint->uniqueSlug,
                        [
                            '%locale%' => $locale,
                            '%slug%'   => $slugContent,
                        ]
                    );
                }

            } else {
                $slugContent = GenerateSlugForTranslations::transliteration($content);

                $result = $this->getSlug($entityRepository, $slugContent, 'slug', $entity->getId(), $locale);

                if ($result !== null) {
                    $this->context->addViolation(
                        $constraint->uniqueSlug,
                        [
                            '%locale%' => $locale,
                            '%slug%'   => $slugContent,
                        ]
                    );
                }

            }
        }
    }

    /**
     * Check if slug exists
     *
     * @param $entityRepository
     * @param $slug
     * @param $slugField
     * @param $id
     * @param $locale
     *
     * @return mixed
     */
    protected function getSlug($entityRepository, $slug, $slugField, $id, $locale)
    {
        $qb = $entityRepository->createQueryBuilder('e')
            ->select('e')
            ->leftJoin('e.translations', 't')
            ->andWhere('t.field = :slugField')
            ->andWhere('t.locale = :locale')
            ->andWhere('t.content = :slug')
            ->setParameters(['slug' => $slug, 'slugField' => $slugField, 'locale' => $locale]);

        if ($id) {
            $qb->andWhere('e.id != :id')
                ->setParameter('id', $id);
        }

        try {
            return $qb->getQuery()->getOneOrNullResult();
        } catch (NonUniqueResultException $e) {
            return false;
        }
    }

}

