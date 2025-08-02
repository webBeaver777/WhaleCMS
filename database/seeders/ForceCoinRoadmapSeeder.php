<?php

namespace Database\Seeders;

use App\Models\ForceCoinRoadmap;
use App\Models\Translation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ForceCoinRoadmapSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ForceCoinRoadmap::insert([
            [
                'id' => 1,
                'name' => 'Uniteverse',
                'progress' => 67,
                'color' => 'orange',
                'quarterly_date' => 'Q2 2023',
                'sort_id' => 1,
                'point_text' => null,
                'items' => json_encode(['Forcecoin Multimining'])
            ],
            [
                'id' => 2,
                'name' => 'Uniteverse GameAf 2.1',
                'progress' => 0,
                'color' => 'orange',
                'quarterly_date' => 'Q2 2024',
                'sort_id' => 2,
                'point_text' => null,
                'items' => json_encode(['Chips presale', 'Coinset stop', 'Multimining', 'Sell Forcecoin (DEX 1.1)'])
            ],
            [
                'id' => 3,
                'name' => 'Vesting',
                'progress' => 0,
                'color' => 'violet',
                'quarterly_date' => 'Q2 2023',
                'sort_id' => 3,
                'point_text' => 'Forcecoin pre-run',
                'items' => json_encode(['Forcecoin vesting', 'Forcecoin holding', 'MFS to hMFS holding'])
            ],
            [
                'id' => 4,
                'name' => 'Uniteverse GameAf 2.2',
                'progress' => 0,
                'color' => 'violet',
                'quarterly_date' => 'Q2 2024',
                'sort_id' => 4,
                'point_text' => null,
                'items' => json_encode(['Uniteverse Gamification', 'MFS activation', 'hMFS extension', 'Trade MFS, hMFS (DEX 1.2)'])
            ],
            [
                'id' => 5,
                'name' => 'Uniteverse listing',
                'progress' => 0,
                'color' => 'green',
                'quarterly_date' => 'Q3 2024',
                'sort_id' => 5,
                'point_text' => 'Forcecoin free',
                'items' => json_encode(['CEX listing', 'DEX listing'])
            ],
            [
                'id' => 6,
                'name' => 'Uniteverse staking',
                'progress' => 0,
                'color' => 'green',
                'quarterly_date' => 'Q3 2024',
                'sort_id' => 6,
                'point_text' => null,
                'items' => json_encode(['Uniteverse staking', 'DEX and new liquidity pair'])
            ]
        ]);

        Translation::insert([
            [
                'translatable_id' => 1,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'name',
                'text' => 'Uniteverse'
            ],
            [
                'translatable_id' => 1,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'point_text',
                'text' => null
            ],
            [
                'translatable_id' => 1,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'items',
                'text' => json_encode(["Forcecoin Multimining"])
            ],
            [
                'translatable_id' => 2,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'name',
                'text' => 'Uniteverse GameAf 2.1'
            ],
            [
                'translatable_id' => 2,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'point_text',
                'text' => null
            ],
            [
                'translatable_id' => 2,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'items',
                'text' => json_encode(["Chips presale","Coinset stop","Multimining","Sell Forcecoin (DEX 1.1)"])
            ],
            [
                'translatable_id' => 3,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'name',
                'text' => 'Vesting'
            ],
            [
                'translatable_id' => 3,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'point_text',
                'text' => 'Forcecoin pre-run'
            ],
            [
                'translatable_id' => 3,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'items',
                'text' => json_encode(["Forcecoin vesting","Forcecoin holding","MFS to hMFS holding"])
            ],
            [
                'translatable_id' => 4,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'name',
                'text' => 'Uniteverse GameAf 2.2'
            ],
            [
                'translatable_id' => 4,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'point_text',
                'text' => null
            ],
            [
                'translatable_id' => 4,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'items',
                'text' => json_encode(["Uniteverse Gamification","MFS activation","hMFS extension","Trade MFS, hMFS (DEX 1.2)"])
            ],
            [
                'translatable_id' => 5,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'name',
                'text' => 'Uniteverse listing'
            ],
            [
                'translatable_id' => 5,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'point_text',
                'text' => 'Forcecoin free'
            ],
            [
                'translatable_id' => 5,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'items',
                'text' => json_encode(["CEX listing","DEX listing"])
            ],
            [
                'translatable_id' => 6,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'name',
                'text' => 'Uniteverse staking'
            ],
            [
                'translatable_id' => 6,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'point_text',
                'text' => null
            ],
            [
                'translatable_id' => 6,
                'translatable_type' => 'forcecoin_roadmap',
                'language' => 'en',
                'field' => 'items',
                'text' => json_encode(["Uniteverse staking","DEX and new liquidity pair"])
            ],
        ]);
    }
}
