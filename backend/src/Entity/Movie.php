<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Post;
use App\Repository\MovieRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MovieRepository::class)]
#[ApiResource(
    description: "Opérations sur les films",
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['movie:read']],
            security: 'is_granted("IS_AUTHENTICATED_FULLY")'
        ),
        new Get(
            normalizationContext: ['groups' => ['movie:read']],
            security: 'is_granted("IS_AUTHENTICATED_FULLY")'
        ),
        new Post(
            denormalizationContext: ['groups' => ['movie:write']],
            security: 'is_granted("ROLE_ADMIN")'
        ),
        new Patch(
            denormalizationContext: ['groups' => ['movie:write']],
            security: 'is_granted("ROLE_ADMIN")'
        ),
        new Delete(
            security: 'is_granted("ROLE_ADMIN")'
        )

    ]
)]
class Movie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['movie:read'])]
    private ?int $id = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255)]
    #[Groups(['movie:read', 'movie:write'])]
    private ?string $titre = null;

    #[Assert\NotBlank]
    #[ORM\Column]
    #[Groups(['movie:read', 'movie:write'])]
    private ?int $duree = null;

    #[Assert\NotBlank]
    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['movie:read', 'movie:write'])]
    private ?string $description = null;

    #[Assert\NotBlank]
    #[ORM\Column]
    #[Groups(['movie:read', 'movie:write'])]
    private ?\DateTimeImmutable $dateSortie = null;

    // #[Assert\NotBlank]
    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['movie:read', 'movie:write'])]
    private ?string $image = null;

    #[Assert\NotBlank]
    #[ORM\Column(length: 255, nullable: true)]
    #[Groups(['movie:read', 'movie:write'])]
    private ?string $urlBandeAnnonce = null;

    #[Assert\NotBlank(
        message: "Veuillez choisir un type"
    )]
    #[ORM\ManyToOne(inversedBy: 'movies')]
    #[ORM\JoinColumn(nullable: false)]
    #[ApiProperty(readableLink: true)]
    #[Groups(['movie:read', 'movie:write'])]
    private ?Type $type = null;

    /**
     * @var Collection<int, Genre>
     */
    #[ORM\ManyToMany(targetEntity: Genre::class, inversedBy: 'movies')]
    #[Groups(['movie:read', 'movie:write'])]
    private Collection $genres;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'favorites')]
    private Collection $favoriteByUsers;

    public function __construct()
    {
        $this->genres = new ArrayCollection();
        $this->favoriteByUsers = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDuree(): ?int
    {
        return $this->duree;
    }

    public function setDuree(int $duree): static
    {
        $this->duree = $duree;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getDateSortie(): ?\DateTimeImmutable
    {
        return $this->dateSortie;
    }

    public function setDateSortie(\DateTimeImmutable $dateSortie): static
    {
        $this->dateSortie = $dateSortie;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    public function getUrlBandeAnnonce(): ?string
    {
        return $this->urlBandeAnnonce;
    }

    public function setUrlBandeAnnonce(?string $urlBandeAnnonce): static
    {
        $this->urlBandeAnnonce = $urlBandeAnnonce;

        return $this;
    }

    public function getType(): ?Type
    {
        return $this->type;
    }

    public function setType(?Type $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return Collection<int, Genre>
     */
    public function getGenres(): Collection
    {
        return $this->genres;
    }

    public function addGenre(Genre $genre): static
    {
        if (!$this->genres->contains($genre)) {
            $this->genres->add($genre);
        }

        return $this;
    }

    public function removeGenre(Genre $genre): static
    {
        $this->genres->removeElement($genre);

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getFavoriteByUsers(): Collection
    {
        return $this->favoriteByUsers;
    }

    public function addFavoriteByUser(User $favoriteByUser): static
    {
        if (!$this->favoriteByUsers->contains($favoriteByUser)) {
            $this->favoriteByUsers->add($favoriteByUser);
            $favoriteByUser->addFavorite($this);
        }

        return $this;
    }

    public function removeFavoriteByUser(User $favoriteByUser): static
    {
        if ($this->favoriteByUsers->removeElement($favoriteByUser)) {
            $favoriteByUser->removeFavorite($this);
        }

        return $this;
    }
}
