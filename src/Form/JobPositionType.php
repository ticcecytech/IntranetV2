<?php

namespace App\Form;

use App\Entity\JobPosition;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class JobPositionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name')
            ->add('Active')
            ->add('Type', ChoiceType::class, [
                'choices' => [
                    'Directivo' => 'Directivo',
                    'Administrativo' => 'Administrativo',
                    'Docente' => 'Docente'
                ],
                'mapped' => true
            ])
            ->add('JobPositionDepends')
            ->add('EconomicZone', ChoiceType::class, [
                'choices' => [
                    '2' => '2',
                    '3' => '2',
                ]
            ])
            ->add('SalaryLevel')
            ->add('NumberOfStalls')
            ->add('Hours')
            ->add('Salary', MoneyType::class, [
                'divisor' => 1,
                'currency' => 'MXN',
                'required' => false,
                //'empty_data' => 'J'
            ])
            //->add('SalaryLetter')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => JobPosition::class,
        ]);
    }
}
