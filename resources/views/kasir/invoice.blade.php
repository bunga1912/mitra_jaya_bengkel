@extends('layouts.kasir')
@section('title','Invoice')
@section('page-title','Invoice PDF')
@section('page-sub','Generate dan cetak invoice pembayaran pelanggan')

@section('content')
<div class="card-custom">
    <div class="card-header-custom">
        <h6><i class="bi bi-file-earmark-pdf me-2"></i>Daftar Invoice</h6>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0" style="font-size:13px">
            <thead style="background:#f8f9fa">
                <tr>
                    <th class="ps-3">No. Invoice</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Total</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $inv)
                <tr>
                    <td class="ps-3 fw-500">{{ $inv['id'] }}</td>
                    <td>{{ $inv['nama'] }}</td>
                    <td class="text-muted">{{ $inv['layanan'] }}</td>
                    <td class="fw-500">{{ $inv['total'] }}</td>
                    <td class="text-muted">{{ $inv['tanggal'] }}</td>
                    <td class="text-muted">{{ $inv['metode'] }}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-danger" style="font-size:11px;padding:2px 8px" onclick="cetakInvoice('{{ $inv['id'] }}')">
                            <i class="bi bi-printer me-1"></i>Cetak PDF
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
function cetakInvoice(id) {
    alert('Generate PDF Invoice ' + id + '...\n(Fitur ini akan terhubung ke DomPDF saat implementasi database)');
}
</script>
@endpush