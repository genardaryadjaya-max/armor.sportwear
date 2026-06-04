@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-black text-gray-900 mb-8">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- ===== LEFT: CUSTOMER DATA ===== -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Data Customer -->
                <div class="card">
                    <div class="card-body">
                        <h2 class="font-bold text-gray-900 mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 bg-brand-navy rounded-full flex items-center justify-center text-white text-xs font-bold">1</div>
                            Data Penerima
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_name"
                                       value="{{ old('customer_name', $user->name) }}"
                                       class="form-input @error('customer_name') border-red-400 @enderror"
                                       required>
                                @error('customer_name')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="form-label">Nomor WhatsApp <span class="text-red-500">*</span></label>
                                <input type="text" name="customer_phone"
                                       value="{{ old('customer_phone', $user->phone) }}"
                                       placeholder="Contoh: 081234567890"
                                       class="form-input @error('customer_phone') border-red-400 @enderror"
                                       required>
                                @error('customer_phone')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="form-label">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="customer_email"
                                       value="{{ old('customer_email', $user->email) }}"
                                       class="form-input @error('customer_email') border-red-400 @enderror"
                                       required>
                                @error('customer_email')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="form-label">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea name="address" rows="3"
                                          placeholder="Jl. Contoh No. 123, RT/RW..."
                                          class="form-input @error('address') border-red-400 @enderror"
                                          required>{{ old('address') }}</textarea>
                                @error('address')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="form-label">Kota <span class="text-red-500">*</span></label>
                                <input type="text" name="city"
                                       value="{{ old('city') }}"
                                       placeholder="Jakarta Selatan"
                                       class="form-input @error('city') border-red-400 @enderror"
                                       required>
                                @error('city')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="form-label">Provinsi <span class="text-red-500">*</span></label>
                                <input type="text" name="province"
                                       value="{{ old('province') }}"
                                       placeholder="DKI Jakarta"
                                       class="form-input @error('province') border-red-400 @enderror"
                                       required>
                                @error('province')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label class="form-label">Kode Pos <span class="text-red-500">*</span></label>
                                <input type="text" name="postal_code"
                                       value="{{ old('postal_code') }}"
                                       placeholder="12345"
                                       class="form-input @error('postal_code') border-red-400 @enderror"
                                       required>
                                @error('postal_code')<p class="form-error">{{ $message }}</p>@enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="form-label text-gray-500">Catatan Pesanan (opsional)</label>
                                <textarea name="note" rows="2"
                                          placeholder="Contoh: tolong pack dengan bubble wrap, dll."
                                          class="form-input text-sm">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="card">
                    <div class="card-body">
                        <h2 class="font-bold text-gray-900 mb-5 flex items-center gap-2">
                            <div class="w-6 h-6 bg-brand-navy rounded-full flex items-center justify-center text-white text-xs font-bold">2</div>
                            Metode Pembayaran
                        </h2>

                        <div class="space-y-3">
                            @php
                            $methods = [
                                ['value' => 'bank_transfer', 'label' => 'Transfer Bank', 'desc' => 'BCA, Mandiri, BNI, BRI – konfirmasi manual', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                                ['value' => 'qris', 'label' => 'QRIS Manual', 'desc' => 'Scan QRIS dan upload bukti pembayaran', 'icon' => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 4h.01'],
                                ['value' => 'cod', 'label' => 'COD (Bayar di Tempat)', 'desc' => 'Hanya tersedia untuk area tertentu', 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                            ];
                            @endphp

                            @foreach($methods as $method)
                            <label class="flex items-center gap-4 p-4 border-2 border-gray-200 rounded-xl cursor-pointer hover:border-brand-navy transition-all duration-200 has-[:checked]:border-brand-navy has-[:checked]:bg-navy-50">
                                <input type="radio" name="payment_method" value="{{ $method['value'] }}"
                                       {{ old('payment_method', 'bank_transfer') === $method['value'] ? 'checked' : '' }}
                                       class="sr-only">
                                <div class="w-10 h-10 bg-brand-navy/10 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-5 h-5 text-brand-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $method['icon'] }}"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900 text-sm">{{ $method['label'] }}</div>
                                    <div class="text-gray-400 text-xs">{{ $method['desc'] }}</div>
                                </div>
                                <div class="w-5 h-5 border-2 border-gray-300 rounded-full flex-shrink-0 flex items-center justify-center payment-radio-visual">
                                    <div class="w-2.5 h-2.5 bg-brand-navy rounded-full hidden"></div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        @error('payment_method')<p class="form-error mt-2">{{ $message }}</p>@enderror

                        <div class="mt-4 bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-800">
                            <strong>Info:</strong> Setelah checkout, kamu akan mendapatkan nomor invoice dan diarahkan untuk upload bukti pembayaran.
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===== RIGHT: ORDER SUMMARY ===== -->
            <div>
                <div class="card sticky top-24">
                    <div class="card-body">
                        <h2 class="font-bold text-gray-900 mb-4">Ringkasan Pesanan</h2>

                        <div class="space-y-3 max-h-64 overflow-y-auto scrollbar-hidden mb-4">
                            @foreach($cart->items as $item)
                            <div class="flex gap-3 items-start py-2 border-b border-gray-50 last:border-0">
                                <div class="w-12 h-14 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($item->product?->main_image_url)
                                        <img src="{{ $item->product->main_image_url }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">{{ $item->product->name ?? '-' }}</p>
                                    <p class="text-xs text-gray-400">Size {{ $item->size }} × {{ $item->quantity }}</p>
                                    @if($item->custom_name || $item->custom_number)
                                        <p class="text-xs text-blue-600">{{ $item->custom_name }} #{{ $item->custom_number }}</p>
                                    @endif
                                </div>
                                <p class="text-sm font-bold text-gray-800 flex-shrink-0">{{ $item->formatted_subtotal }}</p>
                            </div>
                            @endforeach
                        </div>

                        <div class="border-t border-gray-100 pt-4 mb-5">
                            <div class="flex justify-between font-black text-gray-900 text-xl">
                                <span>Total</span>
                                <span class="text-brand-navy">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary w-full py-4 text-base justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Buat Pesanan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
// Visual update for payment method selection
document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.payment-radio-visual').forEach(el => {
            el.querySelector('div').classList.add('hidden');
        });
        this.closest('label').querySelector('.payment-radio-visual div').classList.remove('hidden');
    });
    // Init
    if (radio.checked) {
        radio.closest('label').querySelector('.payment-radio-visual div').classList.remove('hidden');
    }
});
</script>
@endpush
@endsection
