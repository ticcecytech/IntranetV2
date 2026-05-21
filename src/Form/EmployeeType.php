<?php

namespace App\Form;

use App\Entity\Employee;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\CallbackTransformer;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class EmployeeType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name', TextType::class)
            ->add('Lastname', TextType::class)
            ->add('Mlastname', TextType::class)
            ->add('EmployeeNumber', TextType::class)
            ->add('AdmissionDate', BirthdayType::class, [
                'placeholder' => [
                    'year' => 'Año', 'month' => 'Mes', 'day' => 'Día',
                ],
                'widget' => 'single_text',
            ])
            ->add('Curp',TextType::class)
            ->add('Active')
            ->add('Status', ChoiceType::class, [
                'choices'  => [
                    'Sin Estatus' => null,
                    'Regular' => 'Regular',
                    'Irregular' => 'Irregular',
                    'Baja' => 'Baja',
                ],
                'mapped' => true,
            ])
            ->add('Birthdate', BirthdayType::class, [
                'placeholder' => [
                    'year' => 'Año', 'month' => 'Mes', 'day' => 'Día',
                ],
                'widget' => 'single_text',
            ])
            //->add('Address',TextType::class)

            ->add('AddressStreet',TextType::class)
            ->add('AddressDivision',TextType::class)
            ->add('AddressNumber',TextType::class)
            ->add('AddressZipCode',TextType::class)
            ->add('City',TextType::class)
            ->add('Nationality',TextType::class)
            ->add('MaritalStatus',ChoiceType::class, [
                'choices'  => [
                    'Soltero' => 'Soltero',
                    'Casado' => 'Casado',
                    'Separación en proceso judicial' => 'Separación en proceso judicial',
                    'Viudo' => 'Viudo',
                    'Concubinato' => 'Concubinato',
                    'Otro' => 'Otro',
                ],
                'mapped' => true,
            ])
            ->add('Rfc',TextType::class)
            ->add('Scholarship',TextType::class)
            ->add('Phone',TextType::class)
            ->add('Cellphone',TextType::class)
            ->add('School')
            ->add('Department')
            ->add('JobPosition')
            ->add('Photograph', FileType::class, [
                'mapped' => false,
                'required' => false,
                'attr' => [
                    'accept' => "image/*"
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Employee::class,
        ]);
    }
}
