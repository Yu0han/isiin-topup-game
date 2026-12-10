<x-layouts.app title="Cek pesanan">
    <section class="mx-auto max-w-[640px] px-6 pt-16 pb-24">
        <h1 class="animate-rise font-display text-[clamp(36px,5vw,56px)] leading-tight font-bold tracking-tight">Cek pesanan</h1>
        <p class="animate-rise mt-3 text-muted [animation-delay:.1s]">Masukkan nomor pesanan yang kamu dapat setelah checkout.</p>
        <form method="GET" action="{{ route('orders.lookup') }}" class="animate-rise mt-8 flex flex-wrap gap-3 [animation-delay:.2s]">
            <label class="sr-only" for="invoice">Nomor pesanan</label>
            <input id="invoice" name="invoice" value="{{ $invoice }}" required placeholder="INV-20261211-XXXXX"
                class="h-14 min-w-0 flex-[1_1_280px] rounded-full border border-line-strong bg-card px-6 text-[15px] uppercase outline-none transition focus:border-lime">
            <button class="h-14 rounded-full bg-lime px-7 font-semibold text-on-lime transition hover:-translate-y-0.5">Cek status</button>
        </form>
        @if ($notFound)
            <p class="animate-rise mt-5 text-sm text-red-500">Pesanan dengan nomor itu tidak ditemukan.</p>
        @endif
    </section>
</x-layouts.app>
