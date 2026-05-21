<?php

namespace App\Form;

use App\Entity\ContractCatalog;
use App\Entity\ContractCommentary;
use App\Entity\Contracts;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContractsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Status', ChoiceType::class, [
                'choices' => [
                    'En firmas...' => 'En firmas...',
                    'Firmado' => 'Firmado',
                    'Cancelado' => 'Cancelado',
                    'Pausado' => 'Pausado',
                ],
                'mapped' => true,
            ])
            ->add('Active')
            ->add('CurrentSigner')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contracts::class,
        ]);
    }
}
