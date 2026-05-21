<?php

namespace App\Form;

use App\Entity\EmployeeTeacherHourCategory;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeeTeacherHourCategoryType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name')
            ->add('JobPosition')
            ->add('Type', ChoiceType::class, [
                'choices' => [
                    'Sueldo Unico' => 'Sueldo Unico',
                    'Modificable' => 'Modificable',
                ],
                'mapped' => true
            ])
            ->add('Active')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EmployeeTeacherHourCategory::class,
        ]);
    }
}
