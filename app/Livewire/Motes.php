<?php

namespace App\Livewire;

use Livewire\Component;

class Motes extends Component
{
    public $count = 30;
    public $motes = [];

    public function mount($count = 30)
    {
        $this->count = $count;

        // Only generate motes if not already set
        if (empty($this->motes)) {
            $this->motes = collect(range(0, $this->count - 1))->map(function($i) {
                return [
                    'id' => $i,
                    'top' => rand(0, 100),
                    'left' => rand(0, 100),
                    'delay' => rand(0, 5000) / 1000,
                    'duration' => 3 + rand(0, 5000) / 1000,
                ];
            })->toArray();
        }
    }

    public function render()
    {
        return view('livewire.motes');
    }
}
