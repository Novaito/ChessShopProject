<?php

namespace App\Entity;

use App\Repository\ProductCountryRepository;
use Doctrine\ORM\Mapping as ORM;


#[ORM\Table(name: 'rel_asso_products_countries')]
#[ORM\UniqueConstraint(columns: ['id_product', 'id_country'])]
#[ORM\Entity(repositoryClass: ProductCountryRepository::class)]
class ProductCountry
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Product::class)]
    #[ORM\JoinColumn(name: 'id_product', nullable: false)]
    private ?Product $product = null;

    #[ORM\ManyToOne(targetEntity: Country::class)]
    #[ORM\JoinColumn(name: 'id_country', nullable: false)]
    private ?Country $country = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): static
    {
        $this->product = $product;

        return $this;
    }

    public function getCountry(): ?Country
    {
        return $this->country;
    }

    public function setCountry(?Country $country): static
    {
        $this->country = $country;

        return $this;
    }
}
