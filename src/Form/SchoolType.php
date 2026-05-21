<?php

namespace App\Form;

use App\Entity\School;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SchoolType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name',TextType::class)
            ->add('Address',TextType::class)
            ->add('Type', ChoiceType::class, [
                'choices'  => [
                    'CECyTE' => 'CECyTE',
                    'EMSAD' => 'EMSAD',
                ],
                'mapped' => true,
            ])
            ->add('SchoolNumber',TextType::class)
            ->add('FoundationDate', BirthdayType::class, [
                'placeholder' => [
                    'year' => 'Año', 'month' => 'Mes', 'day' => 'Día',
                ],
                'widget' => 'single_text',
            ])
            ->add('Status', ChoiceType::class, [
                'choices'  => [
                    'Sin Estatus' => null,
                    'Regular' => 'Regular',
                    'Cerrado' => 'Cerrado',
                    'Clausurado' => 'Clausurado',
                ],
                'mapped' => true,
            ])
            ->add('Active')
            ->add('EmployeeDirector')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => School::class,
        ]);
    }
}
