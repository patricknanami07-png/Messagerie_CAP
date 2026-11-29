<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Copie durable d'un fichier envoyé. Lue et écrite par App\Service\FileStore (SQL direct),
 * déclarée ici pour que Doctrine connaisse la table et ne la signale pas comme inconnue.
 */
#[ORM\Entity]
#[ORM\Table(name: 'stored_files')]
#[ORM\UniqueConstraint(name: 'UNIQ_STORED_FILES_FILENAME', columns: ['filename'])]
class StoredFile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $filename = null;

    #[ORM\Column(name: 'mime_type', length: 127)]
    private ?string $mimeType = null;

    #[ORM\Column]
    private ?int $size = null;

    /** @var resource|string|null */
    #[ORM\Column(type: Types::BLOB)]
    private $content = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFilename(): ?string
    {
        return $this->filename;
    }

    public function setFilename(string $filename): static
    {
        $this->filename = $filename;

        return $this;
    }

    public function getMimeType(): ?string
    {
        return $this->mimeType;
    }

    public function setMimeType(string $mimeType): static
    {
        $this->mimeType = $mimeType;

        return $this;
    }

    public function getSize(): ?int
    {
        return $this->size;
    }

    public function setSize(int $size): static
    {
        $this->size = $size;

        return $this;
    }

    /** @return resource|string|null */
    public function getContent()
    {
        return $this->content;
    }

    /** @param resource|string $content */
    public function setContent($content): static
    {
        $this->content = $content;

        return $this;
    }
}
