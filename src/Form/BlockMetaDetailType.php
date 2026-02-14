<?php
namespace App\Form;

use App\Entity\BlockMetaDetail;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BlockMetaDetailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('block', TextType::class)
            ->add('coalField', TextType::class)
            ->add('state', TextType::class)
            ->add('district1', TextType::class)
            ->add('district2', TextType::class)
            ->add('area', TextType::class)
            ->add('typeOfBlock', TextType::class)
            ->add('executedThrough', TextType::class)
            ->add('agency', TextType::class)
            ->add('fundType', TextType::class)
            ->add('envisagedMeterage', NumberType::class)
            ->add('drilledUptoMarch2024', NumberType::class)
            ->add('proposedDrillingFY2024', NumberType::class);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => BlockMetaDetail::class,
        ]);
    }
}
