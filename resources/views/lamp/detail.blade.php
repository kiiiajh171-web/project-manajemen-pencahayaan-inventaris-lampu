<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Detail Lampu</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <a href="/" class="btn btn-secondary mb-3">
        Kembali
    </a>

    <div class="card shadow p-4">

        <h2>{{ $lamp->nama }}</h2>

        <hr>

        @if($lamp->foto)
            <img src="{{ asset('storage/'.$lamp->foto) }}"
                 style="width:250px; max-height:250px; object-fit:contain;">
        @else
            <h1>💡</h1>
        @endif

        <h4 class="mt-4">Spesifikasi Produk</h4>

        <table class="table table-bordered mt-3">

            <tr>
                <th>Merek</th>
                <td>{{ $lamp->merk }}</td>
            </tr>

            <tr>
                <th>Tipe Lampu</th>
                <td>{{ $lamp->tipe }}</td>
            </tr>

            <tr>
                <th>Daya</th>
                <td>{{ $lamp->watt }} Watt</td>
            </tr>

            <tr>
                <th>Lumen</th>
                <td>{{ $lamp->lumen }} Lumen</td>
            </tr>

            <tr>
                <th>Temperatur Warna</th>
                <td>{{ $lamp->kelvin }} Kelvin</td>
            </tr>

            <tr>
                <th>Fitting</th>
                <td>{{ $lamp->fitting }}</td>
            </tr>

            <tr>
                <th>Voltase</th>
                <td>{{ $lamp->voltase }} Volt</td>
            </tr>

            <tr>
                <th>Umur Lampu</th>
                <td>{{ number_format($lamp->umur) }} Jam</td>
            </tr>

            <tr>
                <th>Beam Angle</th>
                <td>{{ $lamp->beam_angle ?? '-' }}°</td>
            </tr>

            <tr>
                <th>Dimensi</th>
                <td>{{ $lamp->dimensi ?? '-' }}</td>
            </tr>

            <tr>
                <th>Sertifikasi</th>
                <td>{{ $lamp->sertifikasi ?? '-' }}</td>
            </tr>

            <tr>
                <th>Harga</th>
                <td>
                    Rp {{ number_format($lamp->harga, 0, ',', '.') }}
                </td>
            </tr>

        </table>

    </div>

</div>

</body>
</html>