<?php

namespace App\Controller\Admin;

use App\Entity\Author;
use Doctrine\ORM\Mapping\Embedded;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\EmailField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;

class AuthorCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Author::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('name'),
            EmailField::new('email'),
            TextField::new('country'),
            IntegerField::new('birthYear'),
            TextField::new('nationality'),
            TextField::new('address.street')->setLabel('Street'),
            TextField::new('address.city')->setLabel('City'),
            TextField::new('address.postalCode')->setLabel('Postal Code'),
            TextField::new('address.country')->setLabel('Address Country'),
            AssociationField::new('books')
                ->setFormTypeOption('by_reference', false)
                ->hideOnForm(),
        ];
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setSearchFields(['address.street']);
    }
}
