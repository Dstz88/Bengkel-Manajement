@forelse ($cart as $item)
    @php $subtotal = $item['price'] * $item['qty']; @endphp
    <div class="pos-cart-item">
        <div>
            <strong>{{ $item['name'] }}</strong>
            <small>Rp {{ number_format($item['price'], 0, ',', '.') }} / {{ $item['unit'] ?? 'pcs' }}</small>
            <div class="pos-qty">
                <form action="{{ route('pos.decrease_product', $item['id']) }}" method="POST">@csrf<button>-</button></form>
                <span>{{ $item['qty'] }} {{ $item['unit'] ?? 'pcs' }}</span>
                <form action="{{ route('pos.increase_product', $item['id']) }}" method="POST">@csrf<button>+</button></form>
            </div>
        </div>
        <div class="text-end">
            <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
            <form action="{{ route('pos.remove_product', $item['id']) }}" method="POST" class="mt-2">
                @csrf @method('DELETE')
                <button class="gr-btn gr-btn-danger gr-btn-sm">Hapus</button>
            </form>
        </div>
    </div>
@empty
    <div class="gr-empty">Keranjang masih kosong. Pilih produk dulu.</div>
@endforelse
