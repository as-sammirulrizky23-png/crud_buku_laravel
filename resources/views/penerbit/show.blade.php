@include('layout.header')

<h3>Detail Penerbit</h3>

<div style="margin-bottom: 15px;">
    <a href="{{ route('penerbit.index') }}" class="btn btn-primary">
        ← Kembali
    </a>
    <a href="{{ route('penerbit.create') }}" class="btn btn-success">
        + Tambah Penerbit
    </a>
</div>

<table>
    <tbody>
        <tr>
            <td width="150"><strong>Nama Penerbit</strong></td>
            <td width="10">:</td>
            <td>{{ $penerbit->nama_penerbit }}</td>
        </tr>
    </tbody>
</table>

@include('layout.footer')
