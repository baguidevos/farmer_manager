<?php

namespace App\Filament\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

class ActionsRapidesWidget extends Widget
{
    protected ?string $heading = '⚡ Actions Rapides';
    protected static ?int $sort = 11;

    protected string $view = 'filament.widgets.actions-rapides-widget';

    protected int|string|array $columnSpan = [
        'md' => 2,
        'xl' => 4,
        'lg' => 2
    ];

    protected function getViewData(): array
    {
        return [
            'actions' => [
                [
                    'label' => 'Ajouter Animal',
                    'icon' => Heroicon::Bolt,
                    'color' => 'primary',
                    // 'url' => route('filament.admin.resources.animaux.create'),
                    'url' => '#',
                    'description' => 'Enregistrer un nouvel animal',
                ],
                [
                    'label' => 'Enregistrer Naissance',
                    'icon' => 'heroicon-o-heart',
                    'color' => 'success',
                    // 'url' => route('filament.admin.resources.naissances.create'),
                    'url' => '#',
                    'description' => 'Nouvelle mise-bas',
                ],
                [
                    'label' => 'Préparer Aliment',
                    'icon' => 'heroicon-o-circle-stack',
                    'color' => 'warning',
                    // 'url' => route('filament.admin.resources.lots-aliment.create'),
                    'url' => '#',
                    'description' => 'Préparer un lot d\'aliment',
                ],
                [
                    'label' => 'Générer Rapport',
                    'icon' => 'heroicon-o-document-chart-bar',
                    'color' => 'info',
                    // 'url' => route('filament.admin.resources.rapports.create'),
                    'url' => '#',
                    'description' => 'Rapport PDF/Excel',
                ],
            ],
        ];
    }
}