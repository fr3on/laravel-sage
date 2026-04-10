<?php

namespace Fr3on\Sage\Pulse;

use Fr3on\Sage\SageStats;
use Laravel\Pulse\Facades\Pulse;
use Laravel\Pulse\Livewire\Card;
use Livewire\Attributes\Lazy;

#[Lazy]
class SagePulseCard extends Card
{
    /**
     * Define the data to be used by the card.
     */
    public function render()
    {
        // For a real package, you'd query the Pulse storage logic.
        // For Sage v0.1, we use the simple SageStats (Cache backed).

        $hits = SageStats::getHits();
        $misses = SageStats::getMisses();
        $total = $hits + $misses;
        $hitRate = $total > 0 ? round(($hits / $total) * 100) : 0;

        // Arbitrary estimation based on token averages for demo purposes
        $tokensSaved = $hits * 1500;
        $costSaved = round($tokensSaved * 0.00001, 2);

        return view('sage::livewire.pulse.sage-card', [
            'hits' => $hits,
            'misses' => $misses,
            'hitRate' => $hitRate,
            'tokensSaved' => $this->formatNumber($tokensSaved),
            'costSaved' => $costSaved,
        ]);
    }

    protected function formatNumber($number)
    {
        if ($number < 1000) {
            return $number;
        }

        return round($number / 1000, 1).'k';
    }
}
