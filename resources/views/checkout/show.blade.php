@extends('layouts.app')

@section('title', 'Checkout - Alamat & Pengiriman')

@section('content')
<div class="fade-in">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Checkout</h1>
            <p class="text-gray-500">Lengkapi alamat, pilih kurir, dan metode pembayaran</p>
            <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto mt-4 rounded-full"></div>
        </div>
        
        <!-- Progress Steps -->
        <div class="flex items-center justify-center mb-8">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-bold">1</div>
                <span class="mx-2 text-sm font-medium text-gray-600">Pilih Layanan</span>
            </div>
            <div class="w-16 h-0.5 bg-blue-500 mx-2"></div>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-500 text-white rounded-full flex items-center justify-center font-bold">2</div>
                <span class="mx-2 text-sm font-medium text-blue-600">Checkout</span>
            </div>
            <div class="w-16 h-0.5 bg-gray-300 mx-2"></div>
            <div class="flex items-center">
                <div class="w-10 h-10 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-bold">3</div>
                <span class="mx-2 text-sm font-medium text-gray-500">Pembayaran</span>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Left Column - Order Summary -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-2xl shadow-sm p-5 sticky top-24">
                    <div class="flex items-center gap-3 mb-4 pb-3 border-b border-gray-100">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                        <h3 class="font-semibold text-gray-800">Ringkasan Pesanan</h3>
                    </div>
                    
                    <div class="space-y-3">
                        <div>
                            <p class="text-xs text-gray-400">Layanan</p>
                            <p class="font-semibold text-gray-800">{{ $booking->service->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Tanggal</p>
                            <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Jumlah</p>
                            <p class="font-semibold text-gray-800">{{ $booking->quantity }} item</p>
                        </div>
                        @if($booking->special_requests)
                        <div>
                            <p class="text-xs text-gray-400">Catatan</p>
                            <p class="text-sm text-gray-600">{{ $booking->special_requests }}</p>
                        </div>
                        @endif
                        
                        <div class="pt-3 border-t border-gray-100">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between mt-2" id="shippingDisplay">
                                <span class="text-gray-600">Ongkos Kirim</span>
                                <span class="font-semibold" id="shippingCostDisplay">-</span>
                            </div>
                            <div class="flex justify-between mt-3 pt-3 border-t border-gray-200">
                                <span class="font-bold text-gray-800">Total</span>
                                <span class="font-bold text-xl gradient-text-premium" id="grandTotalDisplay">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Column - Checkout Form -->
            <div class="md:col-span-2">
                <form action="{{ route('checkout.process', $booking) }}" method="POST" id="checkoutForm">
                    @csrf
                    
                    <!-- Alamat Pengiriman -->
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-500 px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-map-marker-alt text-white"></i>
                                <h3 class="font-semibold text-white">Alamat Pengiriman</h3>
                                <span class="text-xs text-white/80 ml-auto">*Wajib diisi</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        Alamat Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="address" id="address" rows="2" class="input-premium w-full" 
                                              placeholder="Jalan, Nomor Rumah, RT/RW">{{ old('address', $user->address) }}</textarea>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        Kota <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="city" id="city" value="{{ old('city', $user->city) }}" 
                                           class="input-premium w-full" placeholder="Kota">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        Provinsi <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="province" id="province" value="{{ old('province', $user->province) }}" 
                                           class="input-premium w-full" placeholder="Provinsi">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        Kode Pos <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $user->postal_code) }}" 
                                           class="input-premium w-full" placeholder="Kode Pos">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                                        Nomor Telepon <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" 
                                           class="input-premium w-full" placeholder="0812-3456-7890">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kurir & Ongkir -->
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
                        <div class="bg-gradient-to-r from-orange-500 to-red-500 px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-truck text-white"></i>
                                <h3 class="font-semibold text-white">Pilih Kurir & Ongkir</h3>
                                <span class="text-xs text-white/80 ml-auto">*Wajib pilih</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="mb-4">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Kurir</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <label class="cursor-pointer border rounded-xl p-3 text-center hover:bg-gray-50 courier-option">
                                        <input type="radio" name="courier" value="jne" class="hidden courier-input">
                                        <i class="fas fa-truck text-blue-500 text-2xl mb-1"></i>
                                        <p class="font-semibold text-sm">JNE</p>
                                    </label>
                                    <label class="cursor-pointer border rounded-xl p-3 text-center hover:bg-gray-50 courier-option">
                                        <input type="radio" name="courier" value="jnt" class="hidden courier-input">
                                        <i class="fas fa-box text-green-500 text-2xl mb-1"></i>
                                        <p class="font-semibold text-sm">J&T Express</p>
                                    </label>
                                    <label class="cursor-pointer border rounded-xl p-3 text-center hover:bg-gray-50 courier-option">
                                        <input type="radio" name="courier" value="sicepat" class="hidden courier-input">
                                        <i class="fas fa-rocket text-purple-500 text-2xl mb-1"></i>
                                        <p class="font-semibold text-sm">SiCepat</p>
                                    </label>
                                    <label class="cursor-pointer border rounded-xl p-3 text-center hover:bg-gray-50 courier-option">
                                        <input type="radio" name="courier" value="anteraja" class="hidden courier-input">
                                        <i class="fas fa-shipping-fast text-orange-500 text-2xl mb-1"></i>
                                        <p class="font-semibold text-sm">AnterAja</p>
                                    </label>
                                </div>
                                <input type="hidden" name="shipping_service" id="shipping_service">
                                <input type="hidden" name="shipping_cost" id="shipping_cost">
                            </div>
                            
                            <div id="serviceOptions" class="hidden">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih Layanan</label>
                                <div id="serviceList" class="grid grid-cols-1 md:grid-cols-3 gap-3"></div>
                            </div>
                            
                            <div class="mt-4 p-3 bg-gray-50 rounded-xl">
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-info-circle text-blue-500 mr-1"></i>
                                    Ongkir akan dihitung berdasarkan alamat yang Anda masukkan
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Metode Pembayaran -->
                    <div class="bg-white rounded-2xl shadow-sm overflow-hidden mb-6">
                        <div class="bg-gradient-to-r from-green-500 to-teal-500 px-6 py-4">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-credit-card text-white"></i>
                                <h3 class="font-semibold text-white">Metode Pembayaran</h3>
                                <span class="text-xs text-white/80 ml-auto">*Pilih salah satu</span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition payment-method has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50">
                                    <input type="radio" name="payment_method" value="bank_transfer" class="absolute opacity-0" required>
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-university text-blue-600 text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">Bank Transfer</p>
                                            <p class="text-xs text-gray-500">BCA, Mandiri, BNI</p>
                                        </div>
                                    </div>
                                    <div class="absolute top-2 right-2 w-4 h-4 rounded-full border-2 border-gray-300"></div>
                                </label>
                                
                                <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition payment-method has-[:checked]:border-green-500 has-[:checked]:bg-green-50">
                                    <input type="radio" name="payment_method" value="ewallet" class="absolute opacity-0">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-mobile-alt text-green-600 text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">E-Wallet</p>
                                            <p class="text-xs text-gray-500">OVO, DANA, GoPay</p>
                                        </div>
                                    </div>
                                    <div class="absolute top-2 right-2 w-4 h-4 rounded-full border-2 border-gray-300"></div>
                                </label>
                                
                                <label class="relative flex items-center p-4 border-2 rounded-xl cursor-pointer transition payment-method has-[:checked]:border-purple-500 has-[:checked]:bg-purple-50">
                                    <input type="radio" name="payment_method" value="cod" class="absolute opacity-0">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-money-bill-wave text-purple-600 text-lg"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">COD</p>
                                            <p class="text-xs text-gray-500">Bayar di Tempat</p>
                                        </div>
                                    </div>
                                    <div class="absolute top-2 right-2 w-4 h-4 rounded-full border-2 border-gray-300"></div>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-purple-500 text-white py-3 rounded-xl font-semibold hover:shadow-lg transition transform hover:scale-[1.02]">
                        <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pesanan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Data ongkir dari server
    const baseShippingCost = {{ $shipping['cost'] }};
    const shippingEstimation = "{{ $shipping['estimation'] }}";
    const subtotal = {{ $booking->total_price }};
    
    let selectedCourier = null;
    let selectedService = null;
    let currentShippingCost = baseShippingCost;
    
    // Update tampilan ongkir
    function updateShippingDisplay() {
        const shippingCostElem = document.getElementById('shippingCostDisplay');
        const grandTotalElem = document.getElementById('grandTotalDisplay');
        
        if (shippingCostElem) {
            shippingCostElem.innerHTML = 'Rp ' + currentShippingCost.toLocaleString('id-ID');
        }
        
        const grandTotal = subtotal + currentShippingCost;
        if (grandTotalElem) {
            grandTotalElem.innerHTML = 'Rp ' + grandTotal.toLocaleString('id-ID');
        }
        
        document.getElementById('shipping_cost').value = currentShippingCost;
    }
    
    // Hitung ulang ongkir berdasarkan alamat
    async function calculateShipping() {
        const city = document.getElementById('city').value;
        const province = document.getElementById('province').value;
        const postalCode = document.getElementById('postal_code').value;
        
        if (!city && !province && !postalCode) return;
        
        try {
            const response = await fetch('{{ route("calculate.shipping") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ city, province, postal_code: postalCode })
            });
            
            const data = await response.json();
            if (data.success) {
                currentShippingCost = data.cost;
                updateShippingDisplay();
            }
        } catch (error) {
            console.error('Error calculating shipping:', error);
        }
    }
    
    // Event listener untuk alamat
    document.getElementById('city')?.addEventListener('change', calculateShipping);
    document.getElementById('province')?.addEventListener('change', calculateShipping);
    document.getElementById('postal_code')?.addEventListener('change', calculateShipping);
    
    // Courier selection
    document.querySelectorAll('.courier-option').forEach(option => {
        option.addEventListener('click', function() {
            const radio = this.querySelector('.courier-input');
            if (radio) {
                radio.checked = true;
                selectedCourier = radio.value;
                
                // Highlight selected
                document.querySelectorAll('.courier-option').forEach(opt => {
                    opt.classList.remove('border-blue-500', 'bg-blue-50');
                });
                this.classList.add('border-blue-500', 'bg-blue-50');
                
                // Show service options with dummy data
                const serviceDiv = document.getElementById('serviceOptions');
                const serviceList = document.getElementById('serviceList');
                
                serviceDiv.classList.remove('hidden');
                
                // Dummy service options (bisa diganti dengan API real)
                const services = {
                    'jne': [
                        { code: 'REG', name: 'Reguler', cost: currentShippingCost, est: '2-3 hari' },
                        { code: 'YES', name: 'YES (Yakin Esok)', cost: currentShippingCost + 15000, est: '1 hari' },
                        { code: 'OKE', name: 'OKE', cost: currentShippingCost - 5000, est: '4-5 hari' }
                    ],
                    'jnt': [
                        { code: 'REG', name: 'Reguler', cost: currentShippingCost, est: '2-3 hari' },
                        { code: 'EZ', name: 'EZ (Ekonomi)', cost: currentShippingCost - 3000, est: '4-6 hari' },
                        { code: 'ONS', name: 'ONS (One Night)', cost: currentShippingCost + 20000, est: '1 hari' }
                    ],
                    'sicepat': [
                        { code: 'REG', name: 'Reguler', cost: currentShippingCost, est: '2-3 hari' },
                        { code: 'BEST', name: 'BEST', cost: currentShippingCost + 10000, est: '2 hari' },
                        { code: 'GOKIL', name: 'Gokil Kilat', cost: currentShippingCost + 25000, est: '1 hari' }
                    ],
                    'anteraja': [
                        { code: 'REG', name: 'Reguler', cost: currentShippingCost, est: '2-4 hari' },
                        { code: 'SAME', name: 'Same Day', cost: currentShippingCost + 30000, est: '1 hari' }
                    ]
                };
                
                const currentServices = services[selectedCourier] || [];
                serviceList.innerHTML = currentServices.map(service => `
                    <label class="cursor-pointer border rounded-xl p-3 text-center hover:bg-gray-50 service-option ${selectedService === service.code ? 'border-green-500 bg-green-50' : ''}">
                        <input type="radio" name="shipping_service" value="${service.code}" class="hidden service-input" ${selectedService === service.code ? 'checked' : ''}>
                        <p class="font-semibold text-sm">${service.name}</p>
                        <p class="text-xs text-gray-500">${service.est}</p>
                        <p class="font-bold text-blue-600 text-sm">Rp ${service.cost.toLocaleString('id-ID')}</p>
                    </label>
                `).join('');
                
                // Add service selection event
                document.querySelectorAll('.service-option').forEach(opt => {
                    opt.addEventListener('click', function(e) {
                        const radio = this.querySelector('.service-input');
                        if (radio) {
                            radio.checked = true;
                            selectedService = radio.value;
                            
                            document.querySelectorAll('.service-option').forEach(o => {
                                o.classList.remove('border-green-500', 'bg-green-50');
                            });
                            this.classList.add('border-green-500', 'bg-green-50');
                            
                            // Update shipping cost based on selected service
                            const serviceData = currentServices.find(s => s.code === selectedService);
                            if (serviceData) {
                                currentShippingCost = serviceData.cost;
                                updateShippingDisplay();
                            }
                        }
                    });
                });
            }
        });
    });
    
    // Initial shipping display
    updateShippingDisplay();
</script>
@endsection