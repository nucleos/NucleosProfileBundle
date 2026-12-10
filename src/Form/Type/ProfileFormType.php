<?php

declare(strict_types=1);

/*
 * (c) Christian Gripp <mail@core23.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Nucleos\ProfileBundle\Form\Type;

use Nucleos\UserBundle\Model\UserInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\LocaleType;
use Symfony\Component\Form\Extension\Core\Type\TimezoneType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * @extends AbstractType<UserInterface>
 */
final class ProfileFormType extends AbstractType
{
    /**
     * @phpstan-var class-string<UserInterface>
     */
    private string $class;

    /**
     * @phpstan-param class-string<UserInterface> $class The User class name
     */
    public function __construct(string $class)
    {
        $this->class = $class;
    }

    /**
     * @param array<mixed> $options
     */
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('locale', LocaleType::class, [
                'label'              => 'form.locale',
                'required'           => false,
            ])
            ->add('timezone', TimezoneType::class, [
                'label'              => 'form.timezone',
                'required'           => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class'         => $this->class,
            'csrf_token_id'      => 'profile',
            'translation_domain' => 'NucleosProfileBundle',
        ]);
    }
}
