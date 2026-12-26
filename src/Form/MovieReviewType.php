<?php

namespace App\Form;

use App\Entity\MovieReview;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MovieReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title')
            ->add('director')
            ->add('genre')
            ->add('rating', null, [
                'label' => 'Rating /10',
                'attr' => [
                    'min' => 0,
                    'max' => 10,
                ],
            ])
            ->add('watchType')
            ->add('reviewText')
            ->add('watchedAt', null, [
                'widget' => 'single_text',
                'label' => 'Watched At',
            ])
            ->add('createdAt', null, [
                'widget' => 'single_text',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => MovieReview::class,
        ]);
    }
}
