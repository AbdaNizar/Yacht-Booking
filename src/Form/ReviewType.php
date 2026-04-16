<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('rating', IntegerType::class, [
                'label' => 'Rating',
                'required' => true,
                'attr' => [
                    'class' => 'hidden-rating',
                    'min' => 1,
                    'max' => 5,
                ],
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Your Review',
                'required' => true,
                'attr' => [
                    'rows' => 4,
                    'placeholder' => 'Write your review here...',
                ],
            ])
            // Submit button
            ->add('submit', SubmitType::class, [
                'label' => 'Submit Review',
                'attr' => [
                    'class' => 'btn btn-primary',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
