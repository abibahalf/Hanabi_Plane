<x-layouts.app title="Uji tema Hanabi">
    <h1 class="font-display text-4xl font-extrabold">Selamat siang, Abibah</h1>
    <p class="mt-1 text-sm text-muted">Halaman uji tema neumorfisme Hanabi.</p>

    <div class="mt-6 grid gap-6 md:grid-cols-3">
        <article class="card p-6">
            <p class="text-xs tracking-widest text-pink-500">HARIAN</p>
            <p class="mt-3 font-display text-5xl font-extrabold">67%</p>
            <p class="text-sm text-muted">4 dari 6 item</p>
            <div class="mt-4 h-2 rounded-full bg-white"><div class="h-full w-2/3 rounded-full bg-linear-to-r from-pink-500 to-pink-200"></div></div>
        </article>
        <article class="card p-6">
            <p class="text-xs tracking-widest text-teal-600">MINGGUAN</p>
            <p class="mt-3 font-display text-5xl font-extrabold">60%</p>
            <p class="text-sm text-muted">9 dari 15 item</p>
            <div class="mt-4 h-2 rounded-full bg-white"><div class="h-full w-3/5 rounded-full bg-linear-to-r from-teal-600 to-teal-300"></div></div>
        </article>
        <article class="well p-6">
            <p class="text-xs tracking-widest text-sky-500">BULANAN</p>
            <p class="mt-3 font-display text-5xl font-extrabold">65%</p>
            <p class="text-sm text-muted">31 dari 48 item (kartu tenggelam)</p>
        </article>
    </div>

    <div class="mt-6 flex flex-wrap items-center gap-4">
        <input class="well h-11 min-w-60 px-4 text-sm outline-none" placeholder="Kolom isian tenggelam">
        <button class="h-11 rounded-full bg-linear-to-br from-pink-400 to-pink-500 px-6 text-sm font-bold text-ink shadow-card">+ Item baru</button>
    </div>
        <div class="mt-6">
        <livewire:uji-hitung />
    </div>
</x-layouts.app>