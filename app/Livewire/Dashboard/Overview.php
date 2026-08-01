<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Lead;
use Illuminate\Support\Facades\Auth;

class Overview extends Component
{
    public int $totalLeads = 0;
    public int $hotLeads = 0;
    public int $wonDeals = 0;
    public float $estimatedRevenue = 0.00;

    public function mount()
    {
        $agencyId = Auth::user()->agency_id;
        
        if ($agencyId) {
            $this->totalLeads = Lead::where('agency_id', $agencyId)->count();
            // Mock definitions based on our future modules
            $this->hotLeads = Lead::where('agency_id', $agencyId)->where('score', '>', 80)->count();
            $this->wonDeals = Lead::where('agency_id', $agencyId)->where('status', 'won')->count();
            
            // Dummy revenue calculation for visual representation until finance module is up
            $this->estimatedRevenue = $this->wonDeals * 1500.00; 
        }
    }

    public function render()
    {
        return view('livewire.dashboard.overview')
            ->layout('layouts.app');
    }
}
