<?php

namespace Axioma\PageBundle\Validator\Constraints;

use Doctrine\ORM\EntityManager;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Axioma\PageBundle\Attribute\TranslatableField;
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

    public function __construct(EntityManager $em, TranslatorInterface $translator)
    {
        $this->em = $em;
        $this->translator = $translator;
    }

    public function validate($entity, Constraint $constraint): void
    {
        if (!$constraint instanceof Translatable) {
            throw new UnexpectedTypeException($constraint, Translatable::class);
        }

        $reflectionClass = new \ReflectionClass($entity::class);
        $properties = $this->em->getClassMetadata($entity::class)->getFieldNames();

        $className = explode('\\', $entity::class);
        $className = end($className);

        foreach ($properties as $property) {
            $reflectionProperty = $reflectionClass->getProperty($property);
            $attributes = $reflectionProperty->getAttributes(TranslatableField::class);

            foreach ($attributes as $attribute) {
                $translatableField = $attribute->newInstance();

                if ($translatableField->value) {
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
