import './bootstrap';

// IMPORTANT: Ne PAS importer ni démarrer Alpine.js ici !
// Livewire 4 inclut et démarre Alpine automatiquement via @livewireScripts.
// Un double Alpine.start() casse wire:click, wire:model et les autres directives Livewire.

import Chart from 'chart.js/auto';
window.Chart = Chart;
