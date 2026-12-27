<?php

namespace App\Entity;

use App\Enum\DocumentSourceType;
use App\Enum\DocumentStatus;
use App\Repository\DocumentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DocumentRepository::class)]
#[ORM\Table(name: 'document')]
#[ORM\Index(name: 'idx_document_filter', columns: ['category', 'access_role', 'status'])]
#[ORM\HasLifecycleCallbacks]
class Document
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $title;

    #[ORM\Column(length: 32, enumType: DocumentSourceType::class)]
    private DocumentSourceType $sourceType;

    #[ORM\Column(length: 512, nullable: true)]
    private ?string $storagePath = null;

    #[ORM\Column(length: 64)]
    private string $category;

    #[ORM\Column(length: 64)]
    private string $accessRole = 'staff';

    #[ORM\Column(enumType: DocumentStatus::class)]
    private DocumentStatus $status = DocumentStatus::Pending;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $errorMessage = null;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    /**
     * @var Collection<int, DocumentChunk>
     */
    #[ORM\OneToMany(targetEntity: DocumentChunk::class, mappedBy: 'document', orphanRemoval: true)]
    private Collection $chunks;

    public function __construct(
        string $title,
        DocumentSourceType $sourceType,
        string $category,
        ?string $storagePath = null,
        string $accessRole = 'staff', 
    )
    {
        $this->title = $title;
        $this->sourceType = $sourceType;
        $this->category = $category;
        $this->storagePath = $storagePath;
        $this->accessRole = $accessRole;
        $this->chunks = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getSourceType(): DocumentSourceType
    {
        return $this->sourceType;
    }

    public function setSourceType(DocumentSourceType $sourceType): static
    {
        $this->sourceType = $sourceType;

        return $this;
    }

    public function getStoragePath(): ?string
    {
        return $this->storagePath;
    }

    public function setStoragePath(?string $storagePath): static
    {
        $this->storagePath = $storagePath;

        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }

    public function getAccessRole(): string
    {
        return $this->accessRole;
    }

    public function setAccessRole(string $accessRole): static
    {
        $this->accessRole = $accessRole;

        return $this;
    }

    public function getStatus(): DocumentStatus
    {
        return $this->status;
    }

    public function setStatus(DocumentStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }

    public function setErrorMessage(?string $errorMessage): static
    {
        $this->errorMessage = $errorMessage;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createAt): static
    {
        $this->createdAt = $createAt;

        return $this;
    }

    public function getUpdatedAt(): \DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updateAt): static
    {
        $this->updatedAt = $updateAt;

        return $this;
    }

    #[ORM\PrePersist]
    public function onPrePersist(): void
    {
        $now = new \DateTimeImmutable();
        if (!isset($this->createdAt)) {
            $this->createdAt = $now;
        }
        if (!isset($this->updatedAt)) {
            $this->updatedAt = $now;
        }
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    /**
     * @return Collection<int, DocumentChunk>
     */
    public function getChunks(): Collection
    {
        return $this->chunks;
    }

    public function addChunk(DocumentChunk $chunk): static
    {
        if (!$this->chunks->contains($chunk)) {
            $this->chunks->add($chunk);
            $chunk->setDocument($this);
        }

        return $this;
    }
}
