@include('layout.header')

<h3>Detail Kategori</h3>

<div style="margin-bottom: 15px;">
    <a href="{{ route('kategori.index') }}" class="btn btn-primary">
        ← Kembali
    </a>
    <a href="{{ route('kategori.create') }}" class="btn btn-success">
        + Tambah Kategori
    </a>
</div>

<table>
    <tbody>
        <tr>
            <td width="150"><strong>Nama Kategori</strong></td>
            <td width="10">:</td>
            <td>{{ $kategori->nama_kategori }}</td>
        </tr>
    </tbody>
</table>

@include('layout.footer')
