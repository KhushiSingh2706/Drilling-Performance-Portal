<?php
namespace App\Form;

use App\Entity\CompanyLogin;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;

class CompanyLoginType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('nameOfCompany', TextType::class, ['label' => 'Name of Company'])
            ->add('address', TextType::class)
            ->add('phoneNumber', TextType::class, ['label' => 'Phone Number'])
            ->add('email', EmailType::class);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => CompanyLogin::class,
        ]);
    }
}
