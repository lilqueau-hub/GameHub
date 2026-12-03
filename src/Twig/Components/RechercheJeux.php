<?php

namespace App\Twig\Components;

use App\Repository\JeuRepository;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class RechercheJeux
{
    use DefaultActionTrait;

    #[LiveProp(writable: true)]
    public string $titre = '';

    public function __construct(
        private JeuRepository $jeuRepository
    )
    {

    }

    public function getjeux(): array
    {
        if ($this->titre === ''){
            return $this->jeuRepository->findAll();
            
        }
        
        return $this->jeuRepository->rechercheParTitre($this->titre);
    }
}