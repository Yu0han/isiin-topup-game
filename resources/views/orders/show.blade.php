@php
    use App\Enums\OrderStatus;
    $steps = [
        ['Menunggu pembayaran', 'Bayar sebelum batas waktu'],
        ['Pembayaran diterima', 'Dikonfirmasi otomatis'],
        ['Diproses', 'Dikirim ke server game'],
        ['Berhasil', 'Item sudah masuk'],
    ];
    $payload = $order->payment_payload ?? [];
@endphp
<x-layouts.app :title="$order->invoice">
    <div class="mx-auto max-w-[1200px] px-6 pt-6 pb-20"
        x-data="orderStatus(@js(route('orders.status', $order)), @js(['status' => $order->status->value, 'label' => $order->status->label(), 'step' => $order->status->step(), 'final' => $order->status->isFinal()]))">

        <div class="animate-rise flex flex-wrap items-end justify-between gap-3">
            <div>
                <div class="text-sm text-muted">Nomor pesanan</div>
                <h1 class="mt-1.5 font-display text-[clamp(28px,4vw,40px)] font-bold tracking-tight">{{ $order->invoice }}</h1>
            </div>
            <span class="rounded-full px-4 py-2.5 text-sm font-semibold transition"
                :class="status === 'success' ? 'bg-lime text-on-lime' : (status === 'failed' || status === 'expired' ? 'bg-red-500/15 text-red-500' : 'border border-line-strong bg-raised')"
                x-text="label">{{ $order->status->label() }}</span>
        </div>

        {{-- Timeline --}}
        <div class="animate-rise mt-7 rounded-3xl border border-line bg-card p-7 [animation-delay:.05s]">
            <div class="h-1.5 overflow-hidden rounded-full bg-line">
                <div class="h-1.5 rounded-full bg-lime transition-all duration-700" :style="`width: ${[12, 45, 75, 100][step]}%`" style="width: {{ [12, 45, 75, 100][$order->status->step()] }}%"></div>
            </div>
            <ol class="mt-6 grid grid-cols-[repeat(auto-fit,minmax(180px,1fr))] gap-4">
                @foreach ($steps as $i => [$label, $sub])
                    <li class="flex items-center gap-3">
                        <span class="flex size-9 flex-none items-center justify-center rounded-full text-sm font-semibold transition"
                            :class="(step > {{ $i }} || status === 'success') ? 'bg-lime text-on-lime' : (step === {{ $i }} && !final ? 'animate-ring border-2 border-lime text-accent' : 'border border-line-strong text-muted')">
                            <span x-show="step > {{ $i }} || status === 'success'">✓</span>
                            <span x-show="!(step > {{ $i }} || status === 'success')">{{ $i + 1 }}</span>
                        </span>
                        <span class="flex flex-col gap-0.5"><span class="text-[15px] font-semibold">{{ $label }}</span><span class="text-[13px] text-muted">{{ $sub }}</span></span>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="mt-5 flex flex-wrap items-start gap-5">
            <section class="animate-rise min-w-0 flex-[1_1_360px] rounded-3xl border border-line bg-card p-7 [animation-delay:.1s]">
                @switch($order->status)
                    @case(OrderStatus::Pending)
                        @if (isset($payload['qr_string']))
                            <h2 class="text-lg font-semibold">Scan QRIS untuk membayar</h2>
                            <p class="mt-2 text-sm text-muted">Berlaku sampai {{ $order->expires_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB. Bisa dibayar pakai semua e-wallet dan m-banking.</p>
                            <div class="relative mt-5 size-60 rounded-[20px] bg-white p-4">
                                <div x-qr="@js($payload['qr_string'])" class="size-full [&_svg]:size-full"></div>
                                <div class="animate-scan absolute inset-x-2.5 h-[3px] rounded bg-lime"></div>
                            </div>
                        @elseif (isset($payload['pay_code']))
                            <h2 class="text-lg font-semibold">Transfer ke {{ $order->paymentMethod->name }}</h2>
                            <p class="mt-2 text-sm text-muted">Berlaku sampai {{ $order->expires_at?->timezone('Asia/Jakarta')->format('H:i') }} WIB.</p>
                            <div class="mt-5 flex flex-wrap items-center gap-3" x-data="{ copied: false }">
                                <span class="font-display text-3xl font-bold tracking-wide">{{ $payload['pay_code'] }}</span>
                                <button type="button" class="rounded-full border border-line-strong px-4 py-2 text-sm transition hover:-translate-y-0.5"
                                    @click="navigator.clipboard.writeText(@js($payload['pay_code'])); copied = true; setTimeout(() => copied = false, 1500)"
                                    x-text="copied ? 'Tersalin' : 'Salin'">Salin</button>
                            </div>
                        @else
                            <h2 class="text-lg font-semibold">Lanjutkan pembayaran {{ $order->paymentMethod->name }}</h2>
                            @if (isset($payload['checkout_url']) && ! $simulated)
                                <a href="{{ $payload['checkout_url'] }}" class="mt-5 inline-flex h-13 items-center rounded-full bg-lime px-6 font-semibold text-on-lime">Buka halaman pembayaran</a>
                            @else
                                <p class="mt-2 text-sm text-muted">Di aplikasi sungguhan, pembeli diarahkan ke aplikasi {{ $order->paymentMethod->name }}.</p>
                            @endif
                        @endif

                        @if ($simulated)
                            <form method="POST" action="{{ route('orders.simulate', $order) }}" class="mt-6">
                                @csrf
                                <button class="h-13 rounded-full bg-lime px-6 font-semibold text-on-lime transition hover:-translate-y-0.5">Simulasikan pembayaran</button>
                                <p class="mt-3 text-xs text-muted">Mode demo: tombol ini menggantikan konfirmasi dari payment gateway.</p>
                            </form>
                        @endif
                        @break

                    @case(OrderStatus::Success)
                        <div class="animate-pop flex size-16 items-center justify-center rounded-full bg-lime">
                            <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="#0B0B0F" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        </div>
                        <h2 class="mt-5 font-display text-[28px] font-bold">Top up berhasil</h2>
                        <p class="mt-2 text-[15px] leading-relaxed text-muted">{{ $order->product->name }} sudah masuk ke akun {{ $order->nickname ?? $order->account_id }}.</p>
                        @if ($order->supplier_reference)
                            <p class="mt-2 text-sm text-muted">Nomor referensi: <span class="text-ink">{{ $order->supplier_reference }}</span></p>
                        @endif
                        <a href="{{ route('games.show', $order->game) }}" class="mt-6 inline-flex h-13 items-center rounded-full bg-lime px-6 font-semibold text-on-lime transition hover:-translate-y-0.5">Top up lagi</a>
                        @break

                    @case(OrderStatus::Failed)
                        <h2 class="font-display text-[28px] font-bold">Top up gagal</h2>
                        <p class="mt-2 text-[15px] leading-relaxed text-muted">{{ $order->supplier_note ?? 'Terjadi kendala saat memproses pesanan.' }} Dana akan dikembalikan.</p>
                        @break

                    @case(OrderStatus::Expired)
                        <h2 class="font-display text-[28px] font-bold">Pembayaran kedaluwarsa</h2>
                        <p class="mt-2 text-[15px] leading-relaxed text-muted">Batas waktu pembayaran sudah lewat. Silakan buat pesanan baru.</p>
                        <a href="{{ route('games.show', $order->game) }}" class="mt-6 inline-flex h-13 items-center rounded-full bg-lime px-6 font-semibold text-on-lime">Pesan lagi</a>
                        @break

                    @default
                        <h2 class="text-lg font-semibold">Sedang dikirim ke akunmu</h2>
                        <p class="mt-2 text-sm leading-relaxed text-muted">Pembayaran sudah diterima dan pesanan sedang diproses supplier. Halaman ini diperbarui otomatis.</p>
                @endswitch
            </section>

            <aside class="animate-rise min-w-0 flex-[1_1_340px] rounded-3xl border border-line-strong bg-raised p-7 [animation-delay:.15s]">
                <h2 class="text-lg font-semibold">Detail pesanan</h2>
                <dl class="mt-5 flex flex-col gap-3.5 text-[15px]">
                    <div class="flex justify-between gap-3"><dt class="text-muted">Game</dt><dd>{{ $order->game->name }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Akun</dt><dd>{{ $order->accountLabel() }}</dd></div>
                    @if ($order->nickname)
                        <div class="flex justify-between gap-3"><dt class="text-muted">Nickname</dt><dd>{{ $order->nickname }}</dd></div>
                    @endif
                    <div class="flex justify-between gap-3"><dt class="text-muted">Item</dt><dd>{{ $order->product->name }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Metode</dt><dd>{{ $order->paymentMethod->name }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Harga</dt><dd>@rupiah($order->price)</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-muted">Biaya layanan</dt><dd>@rupiah($order->fee)</dd></div>
                </dl>
                <div class="my-5 h-px bg-line-strong"></div>
                <div class="flex items-baseline justify-between"><span class="text-muted">Total</span><span class="font-display text-[28px] font-bold text-accent">@rupiah($order->total)</span></div>
                <p class="mt-4 text-xs leading-relaxed text-muted">Simpan nomor pesanan untuk mengecek status di halaman Cek pesanan.</p>
            </aside>
        </div>
    </div>
</x-layouts.app>
