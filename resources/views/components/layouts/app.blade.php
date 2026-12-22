<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Hanabi' }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-linear-to-br from-base via-raised to-link font-sans text-snow antialiased">
    
<div class="flex min-h-screen flex-col gap-4 p-3.5 lg:flex-row">

    <aside class="flex w-full shrink-0 flex-col gap-1 px-1.5 py-3.5 lg:w-[232px]">
        <div class="flex items-center gap-3 px-3.5 pb-5 pt-1">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-sky-400 to-link">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 7l-5 5 5 5"/><path d="M15 7l5 5-5 5"/></svg>
            </div>
            <span class="font-display text-[22px] font-extrabold tracking-[0.08em] text-white">HANABI</span>
        </div>

        <p class="mx-3.5 mb-0.5 mt-1.5 text-[11px] tracking-widest text-soft">RINGKASAN</p>
        <a href="#" class="flex items-center gap-3 rounded-2xl bg-card px-3.5 py-2.5 text-sm font-bold text-ink shadow-lg">Beranda</a>

        <div class="my-1 flex flex-col gap-0.5 rounded-2xl bg-white/10 p-1.5">
            <a href="#" class="flex items-center gap-3 rounded-xl bg-white/15 px-3 py-2 text-sm text-white"><span class="h-2 w-2 rounded-full bg-pink-400"></span>Harian</a>
            <a href="#" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-snow"><span class="h-2 w-2 rounded-full bg-teal-300"></span>Mingguan</a>
            <a href="#" class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm text-snow"><span class="h-2 w-2 rounded-full bg-sky-400"></span>Bulanan</a>
        </div>

        <p class="mx-3.5 mb-0.5 mt-3 text-[11px] tracking-widest text-soft">KERJA</p>
        <a href="#" class="rounded-2xl px-3.5 py-2.5 text-sm text-snow">Project</a>
        <a href="#" class="rounded-2xl px-3.5 py-2.5 text-sm text-snow">Cycles</a>
        <a href="#" class="rounded-2xl px-3.5 py-2.5 text-sm text-snow">Inbox</a>
        <a href="#" class="rounded-2xl px-3.5 py-2.5 text-sm text-snow">Pengaturan</a>
    </aside>

    <main class="min-w-0 flex-1 rounded-[30px] bg-panel p-6 text-ink shadow-panel">
        {{ $slot }}
    </main>
</div>
</body>
</html>