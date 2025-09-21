<?php

namespace App\Form;

use App\Entity\Etablissement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use App\Enum\Secteur;
use Dom\Entity;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use App\Repository\EtablissementRepository;

class EtablissementType extends AbstractType
{
    private EtablissementRepository $etablissementRepository;

    public function __construct(EtablissementRepository $etablissementRepository)
    {
        $this->etablissementRepository = $etablissementRepository;
    }
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $departements = $this->etablissementRepository->findDistinctDepartements();
        $builder
            ->add('nom')
            ->add('nature')
            ->add('secteur', ChoiceType::class, [
                'choices' => array_combine(Secteur::getValues(), Secteur::cases()), // Associe les labels aux cases
                'choice_label' => fn($choice) => $choice->value, // Afficher la valeur correcte
            ])
            ->add('longitude')
            ->add('latitude')
            ->add('adresse')
            ->add('departement', ChoiceType::class, [
                'choices' => array_combine($departements, $departements),
                'placeholder' => 'Choisissez un département',
            ])
            ->add('region')
            ->add('academie')
            ->add('commune')
            ->add('date_ouverture', null, [
                'widget' => 'single_text',
            ])
            ->add('code_departement')
            ->add('code_academie')
            ->add('code_region')
            ->add('code_commune')
            ->add('coordX')
            ->add('coordY')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Etablissement::class,
            'csrf_protection' => true, // Assure que la protection CSRF est activée
            'csrf_field_name' => '_token',
            'csrf_token_id'   => 'etablissement_item',
        ]);
    }
}
