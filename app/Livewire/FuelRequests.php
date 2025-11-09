<?php

namespace App\Livewire;

use App\Models\FuelRequest;
use Livewire\Component;

class FuelRequests extends Component
{

    public function delete(FuelRequest $id)
    {
        $id->delete();
    }
    public function render()
    {

        return view('livewire.fuel-requests', [
            'requests' => FuelRequest::all()
        ])->layout('livewire.layout.app');
    }
}
