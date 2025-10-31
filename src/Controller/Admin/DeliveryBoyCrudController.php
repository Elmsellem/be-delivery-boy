<?php

namespace App\Controller\Admin;

use App\Entity\DeliveryBoy;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class DeliveryBoyCrudController extends AbstractCrudController
{
    public function __construct(private readonly UserPasswordHasherInterface $passwordHasher)
    {
    }

    public static function getEntityFqcn(): string
    {
        return DeliveryBoy::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('firstName')->setRequired(true),
            TextField::new('lastName')->setRequired(true),
            TextField::new('emailInput', 'Email')
                ->setFormType(EmailType::class)
                ->onlyOnForms()
                ->setRequired(true),
            TextField::new('phone')->setRequired(true),
            ChoiceField::new('status')->setChoices([
                'Active' => DeliveryBoy::ACTIVE,
                'Inactive' => DeliveryBoy::INACTIVE,
            ]),
            TextField::new('email')->onlyOnIndex(),
            TextField::new('plainPasswordInput', 'New Password')
                ->onlyOnForms()
                ->setFormType(PasswordType::class)
                ->setFormTypeOption('required', $pageName === Crud::PAGE_NEW)
                ->setHelp($pageName === Crud::PAGE_EDIT ? 'Leave empty if unchanged': '')
                ->setLabel('Password')
        ];
    }

    /**
     * @param DeliveryBoy $entityInstance
     */
    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $user = new User();
        $user->setRoles(['ROLE_DELIVERY_BOY']);
        $entityInstance->setUser($user);

        $user->setEmail($entityInstance->getEmailInput());
        $this->handlePassword($user, $entityInstance->getPlainPasswordInput());

        $entityManager->persist($user);
        $entityManager->persist($entityInstance);

        parent::persistEntity($entityManager, $entityInstance);
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        $user = $entityInstance->getUser();

        if ($entityInstance->getEmailInput()) {
            $user->setEmail($entityInstance->getEmailInput());
        }

        $this->handlePassword($user, $entityInstance->getPlainPasswordInput());

        $entityManager->persist($user);
        $entityManager->persist($entityInstance);
        $entityManager->flush();
    }

    private function handlePassword(User $user, ?string $password): void
    {
        if ($password !== null) {
            $hashed = $this->passwordHasher->hashPassword($user, $password);
            $user->setPassword($hashed);
            $user->eraseCredentials();
        }
    }
}
