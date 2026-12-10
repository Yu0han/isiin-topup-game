<x-layouts.app :title="'Top up '.$game->name">
    <section class="animate-rise mx-auto flex max-w-[1200px] flex-wrap items-center gap-5 px-6 pt-6 pb-2">
        <div class="flex size-20 items-center justify-center rounded-[22px] font-display text-[26px] font-bold text-white" style="background: {{ $game->color }}">{{ $game->initials }}</div>
        <div>
            <h1 class="font-display text-[40px] font-bold tracking-tight">{{ $game->name }}</h1>
            <div class="mt-2 flex flex-wrap gap-2 text-[13px] text-soft">
                @foreach (['Proses otomatis', $game->platform->label(), 'Buka 24 jam'] as $chip)
                    <span class="rounded-full border border-line-strong bg-raised px-3 py-1.5">{{ $chip }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <form method="POST" action="{{ route('orders.store', $game) }}"
        x-data="checkout(@js($products), @js($methods), @js(old('product_id', $products[0]['id'] ?? null)), @js(old('payment_method_id', $methods[0]['id'] ?? null)))"
        class="mx-auto flex max-w-[1200px] flex-wrap items-start gap-6 px-6 pt-8 pb-20">
        @csrf
        <input type="hidden" name="product_id" :value="productId">
        <input type="hidden" name="payment_method_id" :value="methodId">

        <div class="flex min-w-0 flex-[999_1_600px] flex-col gap-5">
            {{-- 1. Data akun --}}
            <section class="animate-rise rounded-3xl border border-line bg-card p-7 [animation-delay:.05s]">
                <h2 class="flex items-center gap-3 text-lg font-semibold"><span class="flex size-7 items-center justify-center rounded-lg bg-lime text-sm text-on-lime">1</span>Masukkan data akun</h2>
                <div class="mt-5 grid grid-cols-[repeat(auto-fit,minmax(200px,1fr))] gap-3">
                    <label class="flex flex-col gap-2 text-sm text-muted">{{ $game->account_label }}
                        <input name="account_id" value="{{ old('account_id') }}" required autocomplete="off" placeholder="Masukkan {{ $game->account_label }}"
                            class="h-12 rounded-xl border border-line-strong bg-ground px-4 text-[15px] text-ink transition outline-none focus:border-lime">
                    </label>
                    @if ($game->needsZone())
                        <label class="flex flex-col gap-2 text-sm text-muted">{{ $game->zone_label }}
                            <input name="zone_id" value="{{ old('zone_id') }}" required autocomplete="off" placeholder="Masukkan {{ $game->zone_label }}"
                                class="h-12 rounded-xl border border-line-strong bg-ground px-4 text-[15px] text-ink transition outline-none focus:border-lime">
                        </label>
                    @endif
                </div>
                @if ($game->account_hint)
                    <p class="mt-3.5 text-[13px] text-muted">{{ $game->account_hint }}</p>
                @endif
                @error('account_id') <p class="mt-3 text-sm text-red-500">{{ $message }}</p> @enderror
                @error('zone_id') <p class="mt-3 text-sm text-red-500">{{ $message }}</p> @enderror
            </section>

            {{-- 2. Nominal --}}
            <section class="animate-rise rounded-3xl border border-line bg-card p-7 [animation-delay:.1s]">
                <h2 class="flex items-center gap-3 text-lg font-semibold"><span class="flex size-7 items-center justify-center rounded-lg bg-lime text-sm text-on-lime">2</span>Pilih nominal</h2>
                <div class="mt-5 grid grid-cols-[repeat(auto-fill,minmax(170px,1fr))] gap-3">
                    <template x-for="p in products" :key="p.id">
                        <button type="button" @click="productId = p.id" :aria-pressed="productId === p.id"
                            :class="productId === p.id ? 'animate-pop border-lime bg-lime text-on-lime' : 'border-line-strong bg-ground hover:-translate-y-0.5 hover:border-muted'"
                            class="min-h-[84px] rounded-2xl border p-[18px] text-left transition duration-200">
                            <span class="block font-display text-lg font-semibold" x-text="p.name"></span>
                            <span class="mt-1.5 block text-sm opacity-80" x-text="rupiah(p.price)"></span>
                        </button>
                    </template>
                </div>
                @error('product_id') <p class="mt-3 text-sm text-red-500">{{ $message }}</p> @enderror
            </section>

            {{-- 3. Pembayaran --}}
            <section class="animate-rise rounded-3xl border border-line bg-card p-7 [animation-delay:.15s]">
                <h2 class="flex items-center gap-3 text-lg font-semibold"><span class="flex size-7 items-center justify-center rounded-lg bg-lime text-sm text-on-lime">3</span>Pilih pembayaran</h2>
                <div class="mt-5 flex flex-col gap-2.5">
                    <template x-for="m in methods" :key="m.id">
                        <button type="button" @click="methodId = m.id" :aria-pressed="methodId === m.id"
                            :class="methodId === m.id ? 'border-lime bg-picked' : 'border-line-strong bg-ground hover:-translate-y-0.5 hover:border-muted'"
                            class="flex min-h-[60px] items-center justify-between gap-3 rounded-[14px] border px-[18px] py-3.5 text-left transition duration-200">
                            <span class="flex flex-col gap-0.5"><span class="text-[15px] font-semibold" x-text="m.name"></span><span class="text-[13px] text-muted" x-text="m.group"></span></span>
                            <span class="text-sm text-soft" x-text="'+ ' + rupiah(fee(m))"></span>
                        </button>
                    </template>
                </div>
                @error('payment_method_id') <p class="mt-3 text-sm text-red-500">{{ $message }}</p> @enderror
            </section>
        </div>

        {{-- Ringkasan --}}
        <aside class="animate-rise min-w-0 flex-[1_1_340px] rounded-3xl border border-line-strong bg-raised p-7 [animation-delay:.2s] lg:sticky lg:top-6">
            <h2 class="text-lg font-semibold">Ringkasan pesanan</h2>
            <dl class="mt-5 flex flex-col gap-3.5 text-[15px]">
                <div class="flex justify-between gap-3"><dt class="text-muted">Item</dt><dd x-text="product?.name ?? '-'"></dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted">Harga</dt><dd x-text="rupiah(product?.price ?? 0)"></dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted">Metode</dt><dd x-text="method?.name ?? '-'"></dd></div>
                <div class="flex justify-between gap-3"><dt class="text-muted">Biaya layanan</dt><dd x-text="rupiah(method ? fee(method) : 0)"></dd></div>
            </dl>
            <div class="my-5 h-px bg-line-strong"></div>
            <div class="flex items-baseline justify-between"><span class="text-muted">Total bayar</span><span class="font-display text-3xl font-bold text-accent" x-text="rupiah(total)"></span></div>
            <label class="mt-5 flex flex-col gap-2 text-sm text-muted">Nomor WhatsApp (opsional, untuk bukti transaksi)
                <input name="whatsapp" value="{{ old('whatsapp') }}" inputmode="tel" placeholder="08xxxxxxxxxx"
                    class="h-12 rounded-xl border border-line-strong bg-ground px-4 text-[15px] text-ink transition outline-none focus:border-lime">
            </label>
            @error('whatsapp') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
            <button type="submit" class="mt-5 flex h-14 w-full items-center justify-center rounded-full bg-lime font-semibold text-on-lime transition hover:-translate-y-0.5">Bayar sekarang</button>
            <p class="mt-3.5 text-center text-xs leading-relaxed text-muted">Mode demo: tidak ada uang sungguhan yang ditarik.</p>
        </aside>
    </form>

    <script>
        function checkout(products, methods, productId, methodId) {
            return {
                products, methods, productId, methodId,
                get product() { return this.products.find((p) => p.id === Number(this.productId)); },
                get method() { return this.methods.find((m) => m.id === Number(this.methodId)); },
                fee(m) { const price = this.product?.price ?? 0; return Math.ceil(price * m.fee_percent / 100) + m.fee_flat; },
                get total() { return (this.product?.price ?? 0) + (this.method ? this.fee(this.method) : 0); },
                rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); },
            };
        }
    </script>
</x-layouts.app>
