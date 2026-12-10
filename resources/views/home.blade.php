<x-layouts.app>
    {{-- Hero --}}
    <section class="mx-auto flex max-w-[1200px] flex-wrap items-center gap-12 px-6 pt-16 pb-14">
        <div class="min-w-0 flex-[1_1_520px]">
            <div class="animate-rise inline-flex items-center gap-2 rounded-full border border-line-strong bg-raised px-3.5 py-2 text-[13px] text-soft">
                <span class="animate-blink size-2 rounded-full bg-lime"></span>Sistem otomatis aktif 24 jam
            </div>
            <h1 class="animate-rise mt-6 font-display text-[clamp(40px,6vw,72px)] leading-[1.02] font-bold tracking-[-2px] [animation-delay:.1s]">
                Top up game,<br>beres dalam <span class="text-accent">detik.</span>
            </h1>
            <p class="animate-rise mt-6 max-w-[480px] text-lg leading-relaxed text-muted [animation-delay:.2s]">
                Diamond, UC, dan voucher game favoritmu langsung masuk ke akun. Bayar pakai QRIS, e-wallet, atau transfer bank.
            </p>
            <div class="animate-rise mt-9 flex flex-wrap gap-3 [animation-delay:.3s]">
                <a href="#games" class="rounded-full bg-lime px-7 py-4 font-semibold text-on-lime transition hover:-translate-y-0.5">Mulai top up</a>
                <a href="{{ route('orders.lookup') }}" class="rounded-full border border-line-strong px-7 py-4 font-medium transition hover:-translate-y-0.5">Cek pesanan</a>
            </div>
        </div>

        <div class="relative h-[380px] min-w-0 flex-[1_1_380px]" aria-hidden="true">
            <div class="animate-float-a absolute top-8 left-[8%] w-[260px] rounded-3xl border border-line-strong bg-raised p-6 shadow-sm">
                <div class="flex size-[52px] items-center justify-center rounded-[14px] bg-[#3B2A8C] font-display text-lg font-bold text-white">ML</div>
                <div class="mt-4 text-sm text-muted">Mobile Legends</div>
                <div class="mt-1 font-display text-[28px] font-bold">86 Diamond</div>
                <div class="mt-4 flex items-center gap-2 text-sm text-accent">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>Berhasil masuk
                </div>
            </div>
            <div class="animate-float-b absolute top-[170px] right-[4%] w-[230px] rounded-3xl bg-lime p-5 text-on-lime">
                <div class="text-[13px] font-semibold opacity-75">Dibayar via QRIS</div>
                <div class="mt-1.5 font-display text-[26px] font-bold">Rp 24.500</div>
                <div class="mt-3.5 h-1.5 rounded-full bg-black/15"><div class="h-1.5 w-full rounded-full bg-on-lime"></div></div>
                <div class="mt-2.5 text-[13px] font-medium">Selesai dalam 3 detik</div>
            </div>
        </div>
    </section>

    {{-- Metode pembayaran berjalan --}}
    <div class="overflow-hidden border-y border-line py-[18px]" aria-label="Metode pembayaran">
        <div class="animate-marquee flex w-max gap-14 font-display text-lg font-semibold text-muted">
            @foreach ([...$paymentNames, ...$paymentNames] as $name)
                <span>{{ $name }}</span>
            @endforeach
        </div>
    </div>

    {{-- Daftar game --}}
    <section id="games" class="mx-auto max-w-[1200px] scroll-mt-6 px-6 pt-20 pb-10" x-data="{ cat: 'all' }">
        <div class="flex flex-wrap items-end justify-between gap-5">
            <div>
                <h2 class="font-display text-[40px] font-bold tracking-tight">Pilih game</h2>
                <p class="mt-2 text-muted">Game mobile dan PC paling populer, siap diisi.</p>
            </div>
            <div role="tablist" class="flex gap-1.5 rounded-full border border-line-strong bg-raised p-1.5">
                @foreach (['all' => 'Semua', 'mobile' => 'Mobile', 'pc' => 'PC'] as $key => $label)
                    <button type="button" role="tab" @click="cat = '{{ $key }}'" :aria-selected="cat === '{{ $key }}'"
                        :class="cat === '{{ $key }}' ? 'bg-lime text-on-lime' : 'text-muted hover:text-ink'"
                        class="min-h-10 rounded-full px-[18px] text-sm font-medium transition">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="mt-9 grid grid-cols-[repeat(auto-fill,minmax(250px,1fr))] gap-4">
            @foreach ($games as $game)
                <a href="{{ route('games.show', $game) }}" data-reveal style="transition-delay: {{ $loop->index * 50 }}ms"
                    x-show="cat === 'all' || '{{ $game->platform->value }}' === cat || '{{ $game->platform->value }}' === 'both'"
                    x-transition.opacity.duration.300ms
                    class="group block rounded-[20px] border border-line bg-card p-[22px] transition duration-300 hover:-translate-y-1.5 hover:border-lime hover:bg-hover">
                    <div class="flex items-start justify-between">
                        <div class="flex size-14 items-center justify-center rounded-2xl font-display text-lg font-bold text-white transition group-hover:scale-105" style="background: {{ $game->color }}">{{ $game->initials }}</div>
                        <span class="rounded-full bg-chip px-2.5 py-1.5 text-xs text-soft">{{ $game->platform->label() }}</span>
                    </div>
                    <div class="mt-[22px] font-display text-xl font-semibold">{{ $game->name }}</div>
                    <div class="mt-1 text-sm text-muted">{{ $game->item_name }} · mulai @rupiah($game->products_min_price)</div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Cara top up --}}
    <section class="mx-auto max-w-[1200px] px-6 pt-14 pb-16">
        <h2 class="font-display text-[40px] font-bold tracking-tight">Tiga langkah, selesai.</h2>
        <div class="mt-9 grid grid-cols-[repeat(auto-fit,minmax(260px,1fr))] gap-4">
            @foreach ([
                ['Masukkan ID akun', 'Isi User ID game. Nickname dicek otomatis supaya tidak salah kirim.'],
                ['Pilih nominal dan bayar', 'QRIS, DANA, OVO, ShopeePay, atau virtual account bank.'],
                ['Item langsung masuk', 'Pesanan diproses otomatis begitu pembayaran terkonfirmasi. Pantau statusnya kapan saja.'],
            ] as [$step, $text])
                <div data-reveal style="transition-delay: {{ $loop->index * 100 }}ms" class="rounded-[20px] border border-line bg-card p-7">
                    <div class="font-display text-5xl font-bold text-accent">0{{ $loop->iteration }}</div>
                    <h3 class="mt-4 text-lg font-semibold">{{ $step }}</h3>
                    <p class="mt-2 text-[15px] leading-relaxed text-muted">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>
</x-layouts.app>
