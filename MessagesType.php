<?php

namespace App\Form;

use App\Entity\Messages;
use App\Entity\Users;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;

class MessagesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('message', TextareaType::class, [
                'label' => 'Message',
                'attr' => ['class' => 'form-control', 'rows' => 5],
            ])
            ->add('recipient', EntityType::class, [
                'class' => Users::class,
                'choice_label' => 'email',
                'label' => 'Destinataire',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('attachment', FileType::class, [
                'label' => 'Photo, fichier ou document',
                'mapped' => false,
                'required' => false,
                // « image/* » fait proposer l'appareil photo et la galerie sur téléphone
                'attr' => [
                    'class' => 'form-control',
                    'accept' => 'image/*,audio/*,video/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.odt,.ods,.rtf,.txt,.csv,.zip',
                ],
                'constraints' => [
                    new File(
                        maxSize: '10M',
                        mimeTypes: [
                            'application/pdf',
                            'application/msword',
                            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            'application/vnd.ms-excel',
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                            'application/vnd.oasis.opendocument.text',
                            'application/vnd.oasis.opendocument.spreadsheet',
                            'application/rtf',
                            'text/rtf',
                            'text/plain',
                            'text/csv',
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                            'image/gif',
                            'image/heic',
                            'image/heif',
                            'audio/mpeg',
                            'audio/mp4',
                            'audio/ogg',
                            'audio/wav',
                            'audio/webm',
                            'audio/aac',
                            'audio/x-m4a',
                            'video/mp4',
                            'video/webm',
                            'video/quicktime',
                            'video/3gpp',
                            'application/zip',
                            'application/x-zip-compressed',
                        ],
                        mimeTypesMessage: 'Type de fichier non autorisé.',
                    ),
                ],
            ])
            ->add('voice', FileType::class, [
                'label' => false,
                'mapped' => false,
                'required' => false,
                'attr' => ['class' => 'd-none'],
                'constraints' => [
                    new File(
                        maxSize: '10M',
                        mimeTypes: ['audio/webm', 'video/webm', 'audio/ogg', 'audio/mpeg', 'audio/mp4', 'video/mp4', 'audio/wav'],
                        mimeTypesMessage: 'Format audio non valide.',
                    ),
                ],
            ])
            ->add('envoyer', SubmitType::class, [
                'label' => 'Envoyer',
                'attr' => ['class' => 'btn btn-primary'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Messages::class,
        ]);
    }
}