<?php

namespace App\Form;

use App\Entity\Application;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApplicationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Name', TextType::class)
            ->add('Path', TextType::class)
            ->add('Icon', TextType::class)
            ->add('Visible')
            ->add('Active')
            ->add('Status', ChoiceType::class, [
                'choices'  => [
                    'Sin Estatus' => null,
                    'Regular' => 'Regular',
                    'Irregular' => 'Irregular',
                ],
            ])
            ->add('Module')
            //->add('Profiles')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Application::class,
        ]);
    }
}
