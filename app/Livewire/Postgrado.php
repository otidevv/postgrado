<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Postgrado extends Component
{
    public $programs = [];

    public function addProgram($program)
    {
        if (!in_array($program, $this->programs)) {
            $this->programs[] = $program;
        }
    }

    public function removeProgram($program)
    {
        $this->programs = array_values(array_diff($this->programs, [$program]));
    }

    public function clearPrograms()
    {
        $this->programs = [];
    }

    public function render()
    {
        return view('livewire.postgrado');
    }
}
