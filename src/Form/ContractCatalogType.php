<?php

namespace App\Form;

use App\Entity\ContractCatalog;
use KMS\FroalaEditorBundle\Form\Type\FroalaEditorType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContractCatalogType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name')
            ->add('Active')
            ->add('Type', ChoiceType::class, [
                'choices'  => [
                    'Tiempo Determinado' => 'Tiempo Determinado',
                    'Tiempo Indeterminado' => 'Tiempo Indeterminado',
                ],
                'mapped' => true
            ])
            ->add('Status', ChoiceType::class, [
                'choices'  => [
                    'Disponible' => 'Disponible',
                ],
                'mapped' => true
            ])

            ->add('Content', FroalaEditorType::class, [
                //'attr' => array('rows' => '200', 'maxlength' => 1000000),

            ])
            //->add('Employees')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ContractCatalog::class,
        ]);
    }
}
