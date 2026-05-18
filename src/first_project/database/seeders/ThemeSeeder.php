<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Theme;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = [
            [
                'name'   => 'Émeraude',
                'config' => [
                    'primary'                  => '#72fe8f',
                    'primaryContainer'         => '#1cb853',
                    'onPrimaryContainer'       => '#002a0c',
                    'primaryDim'               => '#63ef82',
                    'surfaceDim'               => '#0e0e0e',
                    'surface'                  => '#0e0e0e',
                    'surfaceContainer'         => '#1a1a1a',
                    'surfaceContainerHigh'     => '#20201f',
                    'surfaceContainerHighest'  => '#262626',
                    'onSurfaceVariant'         => '#adaaaa',
                    'outlineVariant'           => '#484847',
                    'gradientFrom'             => '#72fe8f',
                    'gradientTo'               => '#1cb853',
                    'glowColor'                => '#1cb85315',
                ],
                'styles' => null,
            ],
            [
                'name'   => 'Violet Nuit',
                'config' => [
                    'primary'                  => '#c4b5fd',
                    'primaryContainer'         => '#7c3aed',
                    'onPrimaryContainer'       => '#f5f3ff',
                    'primaryDim'               => '#a78bfa',
                    'surfaceDim'               => '#0a0a12',
                    'surface'                  => '#0d0d16',
                    'surfaceContainer'         => '#16162a',
                    'surfaceContainerHigh'     => '#1c1c33',
                    'surfaceContainerHighest'  => '#22223c',
                    'onSurfaceVariant'         => '#aeacc8',
                    'outlineVariant'           => '#3a3a58',
                    'gradientFrom'             => '#c4b5fd',
                    'gradientTo'               => '#7c3aed',
                    'glowColor'                => '#7c3aed15',
                ],
                'styles' => null,
            ],
            [
                'name'   => 'Bleu Électrique',
                'config' => [
                    'primary'                  => '#60a5fa',
                    'primaryContainer'         => '#1d4ed8',
                    'onPrimaryContainer'       => '#eff6ff',
                    'primaryDim'               => '#3b82f6',
                    'surfaceDim'               => '#090d14',
                    'surface'                  => '#0c1117',
                    'surfaceContainer'         => '#14202e',
                    'surfaceContainerHigh'     => '#1a2838',
                    'surfaceContainerHighest'  => '#1e3044',
                    'onSurfaceVariant'         => '#94a3b8',
                    'outlineVariant'           => '#2d3f52',
                    'gradientFrom'             => '#60a5fa',
                    'gradientTo'               => '#1d4ed8',
                    'glowColor'                => '#1d4ed815',
                ],
                'styles' => null,
            ],
            [
                'name'   => 'Ambre Soleil',
                'config' => [
                    'primary'                  => '#fbbf24',
                    'primaryContainer'         => '#b45309',
                    'onPrimaryContainer'       => '#fffbeb',
                    'primaryDim'               => '#f59e0b',
                    'surfaceDim'               => '#110d00',
                    'surface'                  => '#130f00',
                    'surfaceContainer'         => '#201800',
                    'surfaceContainerHigh'     => '#281e00',
                    'surfaceContainerHighest'  => '#312500',
                    'onSurfaceVariant'         => '#c4ad7a',
                    'outlineVariant'           => '#4a3900',
                    'gradientFrom'             => '#fbbf24',
                    'gradientTo'               => '#b45309',
                    'glowColor'                => '#b4530915',
                ],
                'styles' => null,
            ],
        ];

        foreach ($themes as $theme) {
            Theme::updateOrCreate(['name' => $theme['name']], $theme);
        }
    }
}
