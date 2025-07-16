<?php

namespace Axioma\PageBundle\Validator\Constraints;

use Doctrine\ORM\EntityManager;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Doctrine\Common\Annotations\AnnotationReader;
use ReflectionProperty;
use Axioma\PageBundle\Annotation\TranslatableField;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Contracts\Translation\TranslatorInterface;

class TranslatableValidator extends ConstraintValidator
{
    private EntityManager $em;
    private TranslatorInterface $translator;

    /**
     * Error Count
     */
    protected int $error = 0;

    /**
     * @var array Error Fileds, locales
     */
    protected array $errorField = [];

    /**
     * @param EntityManager       $em
     * @param TranslatorInterface $translator
     */
    public function __construct(EntityManager $em, TranslatorInterface $translator)
    {
        $this->em = $em;
        $this->translator = $translator;
    }

    /**
     * {@inheritDoc}
     */
    public function validate($entity, Constraint $constraint): void
    {
        if (!$constraint instanceof Translatable) {
            throw new UnexpectedTypeException($constraint, Translatable::class);
        }

        //Define Annotation Reader
        $reader = new AnnotationReader();
        $properties = $this->em->getClassMetadata(get_class($entity))->getFieldNames();

        $className = explode('\\', get_class($entity));
        $className = end($className);

        foreach ($properties as $property) {

            //Read Fetch Annotations, get TranslatableField if exists
            foreach ($reader->getPropertyAnnotations(new ReflectionProperty(get_class($entity), $property)) as $annotation) {
                if ($annotation instanceof TranslatableField && $annotation->value) {
                    foreach ($entity->getTranslations() as $translations) {
                        if ($translations->getField() === $property && !$translations->getContent()) {
                            $this->error++;
                            $this->errorField[] = ['locale' => $translations->getLocale(), 'field' => $property];
                        }
                    }
                }
            }
        }

        // If got errors add message
        if ($this->error > 0) {
            foreach (($this->errorField) as $value) {
                $toTrans = 'admin.' . lcfirst($className) . '.' . $value['field'];
                $transFieldName = $this->translator->trans($toTrans);

                $this->context->buildViolation($constraint->notNullMessage)
                    ->atPath($value['field'])
                    ->setParameters([
                        '%transFieldName%' => $transFieldName,
                        '%locale%'         => $value['locale'],
                    ])
                    ->addViolation();
            }
        }

    }
}
