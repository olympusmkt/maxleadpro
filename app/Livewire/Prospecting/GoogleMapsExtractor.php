<?php

namespace App\Livewire\Prospecting;

use Livewire\Component;
use App\Actions\Leads\ExtractLeadsFromGoogleAction;
use Illuminate\Support\Facades\Auth;

class GoogleMapsExtractor extends Component
{
    public string $searchQuery = '';
    public array $extractedLeads = [];
    public bool $isExtracting = false;

    public function extract()
    {
        $this->validate([
            'searchQuery' => 'required|min:3'
        ]);

        $this->isExtracting = true;
        
        $agency = Auth::user()->agency;
        if (!$agency) {
            $this->addError('searchQuery', 'Agência não encontrada para este usuário.');
            $this->isExtracting = false;
            return;
        }

        /** @var ExtractLeadsFromGoogleAction $action */
        $action = app(ExtractLeadsFromGoogleAction::class);
        
        try {
            $leads = $action->execute($this->searchQuery, $agency);
            $this->extractedLeads = $leads;
        } catch (\Exception $e) {
            $this->addError('searchQuery', 'Ocorreu um erro na busca: ' . $e->getMessage());
        }

        $this->isExtracting = false;
    }

    public function render()
    {
        return view('livewire.prospecting.google-maps-extractor')
            ->layout('layouts.app');
    }
}

