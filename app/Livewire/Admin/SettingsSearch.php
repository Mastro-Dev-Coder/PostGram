<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithPagination;

class SettingsSearch extends Component
{
    use WithPagination;

    public $search = '';
    public $showResults = false;
    public $selectedGroup = 'site';
    protected $paginationTheme = 'simple-bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatedSearch()
    {
        if (strlen($this->search) >= 2) {
            $this->showResults = true;
            $this->resetPage();
        } else {
            $this->showResults = false;
        }
    }

    public function hideResults()
    {
        $this->showResults = false;
    }

    public function selectSetting($key, $group)
    {
        $this->showResults = false;
        $this->search = '';
        return redirect()->route('admin.settings', ['group' => $group, 'highlight' => $key]);
    }

    public function render()
    {
        $results = collect([]);
        $allGroups = Setting::getGroups();

        if (strlen($this->search) >= 2) {
            $results = Setting::where(function ($q) {
                $q->where('key', 'like', "%{$this->search}%")
                    ->orWhere('name', 'like', "%{$this->search}%")
                    ->orWhere('description', 'like', "%{$this->search}%");
            })
                ->orderBy('group')
                ->orderBy('name')
                ->limit(10)
                ->get();
        }

        return view('livewire.admin.settings-search', [
            'results' => $results,
            'allGroups' => $allGroups,
        ]);
    }
}
