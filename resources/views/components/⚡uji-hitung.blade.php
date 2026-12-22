<?php

use Livewire\Component;

new class extends Component
{
    public int $jumlah = 0;

    public function tambah(): void
    {
        $this->jumlah++;
    }

    public function kurang(): void
    {
        if ($this->jumlah > 0) {
            $this->jumlah--;
        }
    }
};
?>

<div class="card flex items-center gap-5 p-6">
    <button wire:click="kurang" aria-label="Kurangi"
        class="well h-11 w-11 text-xl font-bold text-ink">−</button>

    <span class="min-w-16 text-center font-display text-4xl font-extrabold">{{ $jumlah }}</span>

    <button wire:click="tambah" aria-label="Tambah"
        class="h-11 w-11 rounded-full bg-linear-to-br from-pink-400 to-pink-500 text-xl font-bold text-ink shadow-card">+</button>
</div>