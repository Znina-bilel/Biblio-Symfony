<?php

namespace App\Form;

use App\Entity\Borrowing;
use DateTime;
# use Doctrine\DBAL\Types\DateTimeType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
class BorrowingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateBorrowed',DateTimeType::class,
            [
'widget'=>'single_text','attr' => 
[
'style' => 'width:400px' , 'autofocus' => true, 
'classe' => 'form-control mb-3, col-xs-4' ,
'date_format' => 'dd-MM-YYYY',
]
            ])
            ->add('bookReturned')
            ->add('student')
            ->add('book')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Borrowing::class,
        ]);
    }
}
