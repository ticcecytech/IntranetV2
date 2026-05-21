<?php

namespace App\Form;

use App\Entity\Newspaper;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\UX\Dropzone\Form\DropzoneType;

class NewspaperType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Title')
            ->add('Main')
            ->add('Expiration')
            ->add('ExpirationStartDate', BirthdayType::class, [
                'placeholder' => [
                    'year' => 'Año', 'month' => 'Mes', 'day' => 'Día',
                ],
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('ExpirationEndDate', BirthdayType::class, [
                'placeholder' => [
                    'year' => 'Año', 'month' => 'Mes', 'day' => 'Día',
                ],
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('Type', ChoiceType::class, [
                'choices'  => [
                    'Noticia' => 'Noticia',
                    'Convocatoria' => 'Regular',
                ],
                'mapped' => true,
            ])
            ->add('MainImage', FileType::class, [
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new File([
                        'maxSize' => '10000M',
                        'mimeTypes' => [
                            'image/png',
                            'image/gif',
                            'image/jpeg'
                        ],
                        'mimeTypesMessage' => 'Por favor suba un archivo valido',
                    ])
                ],
            ])
            ->add('Active')
            ->add('Labels')
            //->add('Likes')
            //->add('Dislikes')
            //->add('User')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Newspaper::class,
        ]);
    }
}
