<?php

namespace App\Form;

use App\Entity\EmployeeTeacherSwap;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmployeeTeacherSwapType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Active')
            ->add('Status', ChoiceType::class, [
                'choices' => [
                    'Solicitado' => 'Solicitado',
                    'En Revisión' => 'En Revisión',
                    'Rechazado' => 'Rechazado',
                    'Aprobado' => 'Aprobado',
                    'Cancelado' => 'Cancelado',
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => EmployeeTeacherSwap::class,
        ]);
    }
}
