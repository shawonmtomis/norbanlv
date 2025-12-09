<?php

namespace App\View\Components;

use Illuminate\View\Component;

class StatCard extends Component
{
    public $title;
    public $value;
    public $unit;
    public $icon;
    public $gradient;

    public function __construct($title, $value, $unit = '', $icon = '', $gradient = 'g-primary')
    {
        $this->title = $title;
        $this->value = $value;
        $this->unit  = $unit;
        $this->icon  = $icon;
        $this->gradient = $gradient;
    }

    public function render()
    {
        return view('components.stat-card');
    }
}
