<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Skill;

class SkillTable extends Component
{
    public $skills = [];
    public $form = [
        'id' => null,
        'name' => '',
        'description' => '',
    ];

    public function mount()
    {
        $this->loadSkills();
    }

    public function loadSkills()
    {
        $this->skills = Skill::latest()->get();
    }

    public function save()
    {
        $this->validate([
            'form.name' => 'required',
            'form.description' => 'nullable',
        ]);

        Skill::updateOrCreate(
            ['id' => $this->form['id']],
            [
                'name' => $this->form['name'],
                'description' => $this->form['description'],
                'created_by' => auth()->id(),
            ]
        );

        $this->reset('form');
        $this->loadSkills();
    }

    public function edit($id)
    {
        $skill = Skill::findOrFail($id);
        $this->form = $skill->toArray();
    }

    public function delete($id)
    {
        Skill::destroy($id);
        $this->loadSkills();
    }

    public function render()
    {
        return view('livewire.skill-table');
    }
}
