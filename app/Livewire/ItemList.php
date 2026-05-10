<?php

namespace App\Livewire;

use App\Models\Item;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app')]
class ItemList extends Component
{
    public string $search = '';
    public string $statusFilter = '';

    // Deze functie wordt LIVE aangeroepen bij elke wijziging
    public function render()
    {
        $items = Item::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->get();

        return view('livewire.item-list', [
            'items' => $items,
        ]);
    }

    public function delete(Item $item)
    {
        $item->delete();
        // Livewire herrendert automatisch na deze actie
    }

    public function updateStatus(Item $item, string $status)
    {
        $item->update(['status' => $status]);
    }
}