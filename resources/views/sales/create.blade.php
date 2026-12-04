@extends('layouts.admin')
@section('title', 'Transaksi Penjualan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h3 class="mb-0">Transaksi Penjualan</h3><small class="text-secondary">Tambah barang dan proses pembayaran</small></div><a href="{{ route('sales.index') }}" class="btn btn-secondary">Kembali</a></div>
<form method="POST" action="{{ route('sales.store') }}" id="saleForm">@csrf
<div class="row g-3">
<div class="col-lg-8"><div class="card shadow-sm"><div class="card-body">
<label class="form-label">Nama Pelanggan</label><input name="customer_name" class="form-control mb-3" value="{{ old('customer_name') }}">
<div class="d-flex justify-content-between align-items-center mb-2"><h5 class="mb-0">Produk</h5><button type="button" class="btn btn-sm btn-outline-primary" id="addItem">Tambah Produk</button></div>
<div id="items"><div class="row g-2 mb-2 item-row"><div class="col-md-7"><select name="items[0][lamp_id]" class="form-select lamp-select" required><option value="">Pilih Lampu</option>@foreach($lamps as $lamp)<option value="{{ $lamp->id }}" data-price="{{ $lamp->selling_price }}" data-stock="{{ $lamp->stock }}">{{ $lamp->name }} - Rp {{ number_format($lamp->selling_price,0,',','.') }} (Stok {{ $lamp->stock }})</option>@endforeach</select></div><div class="col-md-3"><input type="number" name="items[0][quantity]" class="form-control quantity" min="1" value="1" required></div><div class="col-md-2"><button type="button" class="btn btn-outline-danger w-100 remove-item">Hapus</button></div></div></div>
</div></div></div>
<div class="col-lg-4"><div class="card shadow-sm"><div class="card-body">
<label class="form-label">Subtotal</label><input id="subtotal" class="form-control mb-2" value="Rp 0" readonly>
<label class="form-label">Diskon</label><input type="number" min="0" name="discount" id="discount" class="form-control mb-2" value="{{ old('discount',0) }}">
<label class="form-label">Total</label><input id="total" class="form-control mb-2 fw-bold" value="Rp 0" readonly>
<label class="form-label">Pembayaran</label><input type="number" min="0" name="payment" id="payment" class="form-control mb-2" value="{{ old('payment',0) }}" required>
<label class="form-label">Kembalian</label><input id="change" class="form-control mb-3" value="Rp 0" readonly>
<button class="btn btn-primary w-100" type="submit">Simpan Transaksi</button>
</div></div></div>
</div>
</form>
@endsection
@section('scripts')
<script>
let itemIndex = 1;
const formatRupiah = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value || 0);
function calculate(){let subtotal=0;document.querySelectorAll('.item-row').forEach(row=>{const select=row.querySelector('.lamp-select');const option=select.options[select.selectedIndex];const price=Number(option?.dataset.price||0);const quantity=Number(row.querySelector('.quantity').value||0);subtotal+=price*quantity;});const discount=Number(document.getElementById('discount').value||0);const total=Math.max(0,subtotal-discount);const payment=Number(document.getElementById('payment').value||0);document.getElementById('subtotal').value=formatRupiah(subtotal);document.getElementById('total').value=formatRupiah(total);document.getElementById('change').value=formatRupiah(Math.max(0,payment-total));}
document.getElementById('addItem').addEventListener('click',()=>{const first=document.querySelector('.item-row');const row=first.cloneNode(true);row.querySelectorAll('select,input').forEach(el=>{if(el.tagName==='SELECT')el.name=`items[${itemIndex}][lamp_id]`;else el.name=`items[${itemIndex}][quantity]`;el.value=el.tagName==='SELECT'?'':1;});document.getElementById('items').appendChild(row);itemIndex++;calculate();});
document.addEventListener('change',e=>{if(e.target.matches('.lamp-select,.quantity'))calculate();});document.addEventListener('input',e=>{if(e.target.matches('.quantity,#discount,#payment'))calculate();});document.addEventListener('click',e=>{if(e.target.matches('.remove-item')){const rows=document.querySelectorAll('.item-row');if(rows.length>1)e.target.closest('.item-row').remove();calculate();}});calculate();
</script>
@endsection
