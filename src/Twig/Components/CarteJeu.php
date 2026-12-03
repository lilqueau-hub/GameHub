<?php

namespace App\Twig\Components;

use App\Entity\Jeu;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
final class CarteJeu
{
    public Jeu $jeu;
}