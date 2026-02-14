<?php
namespace App\Form;

use App\Entity\BlockDetail;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class BlockDetailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('block', TextType::class)
            ->add('date', DateType::class, [
                'widget' => 'single_text'
            ])
            ->add('achievementOnDate', NumberType::class)
            ->add('cumulativeAchievementOfMonth', NumberType::class)
            ->add('achievementInFy', NumberType::class)
            ->add('cumulativeAchievementSinceCommencement', NumberType::class);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => BlockDetail::class,
        ]);
    }
}
