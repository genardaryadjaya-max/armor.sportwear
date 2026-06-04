<!-- Accordion: Description / Composition / Size / Shipping -->
<div x-data="{ open: 'description' }" class="divide-y divide-gray-100 border-t border-gray-100">

    <!-- Description -->
    <div>
        <button type="button" @click="open = open === 'description' ? null : 'description'"
                class="accordion-header">
            <span class="uppercase tracking-wider text-xs font-bold">Description</span>
            <svg class="w-4 h-4 transition-transform duration-200" :class="open === 'description' ? 'rotate-45' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </button>
        <div x-show="open === 'description'" x-collapse class="accordion-body">
            {{ $product->description ?: 'Jersey custom premium dari Armor Sportwear. Dibuat dari bahan berkualitas tinggi dengan proses sublimasi digital untuk hasil cetak yang tajam dan tahan lama.' }}
        </div>
    </div>

    <!-- Composition and Care -->
    <div>
        <button type="button" @click="open = open === 'care' ? null : 'care'"
                class="accordion-header">
            <span class="uppercase tracking-wider text-xs font-bold">Composition and Care</span>
            <svg class="w-4 h-4 transition-transform duration-200" :class="open === 'care' ? 'rotate-45' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </button>
        <div x-show="open === 'care'" x-collapse class="accordion-body">
            @if($product->material)
                <p class="mb-2"><strong>Bahan:</strong> {{ $product->material }}</p>
            @endif
            @if($product->care_instruction)
                <div class="whitespace-pre-line">{{ $product->care_instruction }}</div>
            @else
                <p>Cuci dengan air dingin (maks 30°C). Jangan gunakan pemutih. Keringkan di tempat teduh.</p>
            @endif
        </div>
    </div>

    <!-- Size and Adjust -->
    <div>
        <button type="button" @click="open = open === 'size' ? null : 'size'"
                class="accordion-header">
            <span class="uppercase tracking-wider text-xs font-bold">Size and Adjust</span>
            <svg class="w-4 h-4 transition-transform duration-200" :class="open === 'size' ? 'rotate-45' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </button>
        <div x-show="open === 'size'" x-collapse class="accordion-body">
            <div class="font-mono text-xs leading-relaxed whitespace-pre-line bg-gray-50 rounded-lg p-3">
                {{ $product->size_guide ?: "S  : Lingkar dada 88-96cm, Panjang 67cm\nM  : Lingkar dada 96-104cm, Panjang 69cm\nL  : Lingkar dada 104-112cm, Panjang 71cm\nXL : Lingkar dada 112-120cm, Panjang 73cm\nXXL: Lingkar dada 120-128cm, Panjang 75cm\n3XL: Lingkar dada 128-136cm, Panjang 77cm" }}
            </div>
            <p class="text-xs text-gray-400 mt-2">* Ukuran dapat sedikit berbeda (±2cm). Kami menyarankan memesan satu ukuran lebih besar jika ragu.</p>
        </div>
    </div>

    <!-- Shipping and Returns -->
    <div>
        <button type="button" @click="open = open === 'shipping' ? null : 'shipping'"
                class="accordion-header">
            <span class="uppercase tracking-wider text-xs font-bold">Shipping and Returns</span>
            <svg class="w-4 h-4 transition-transform duration-200" :class="open === 'shipping' ? 'rotate-45' : ''"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </button>
        <div x-show="open === 'shipping'" x-collapse class="accordion-body">
            <ul class="space-y-1.5 text-sm">
                <li class="flex items-start gap-2"><span class="text-emerald-500 mt-0.5">✓</span> Pengiriman ke seluruh Indonesia</li>
                <li class="flex items-start gap-2"><span class="text-emerald-500 mt-0.5">✓</span> Waktu pengerjaan 3-7 hari kerja</li>
                <li class="flex items-start gap-2"><span class="text-emerald-500 mt-0.5">✓</span> Pengiriman via JNE, J&T, SiCepat, GoSend</li>
                <li class="flex items-start gap-2"><span class="text-yellow-500 mt-0.5">!</span> Produk custom tidak dapat dikembalikan kecuali cacat produksi</li>
                <li class="flex items-start gap-2"><span class="text-yellow-500 mt-0.5">!</span> Pastikan data nama, nomor, dan ukuran sudah benar sebelum checkout</li>
            </ul>
        </div>
    </div>
</div>
