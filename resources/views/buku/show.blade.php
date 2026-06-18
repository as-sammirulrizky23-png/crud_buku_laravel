@include('layout.header')

<h3>Detail Buku</h3>

<div style="margin-bottom: 15px;">
    <a href="{{ route('buku.index') }}" class="btn btn-primary">
        ← Kembali
    </a>
    <a href="{{ route('buku.create') }}" class="btn btn-success">
        + Tambah Buku
    </a>
</div>

<table>
    <tbody>
        <tr>
            <td width="150"><strong>Judul Buku</strong></td>
            <td width="10">:</td>
            <td>{{ $buku->judul }}</td>
        </tr>
        <tr>
            <td>Pengarang</td>
            <td>:</td>
            <td>{{ $buku->pengarang }}</td>
        </tr>
        <tr>
            <td>Tahun Terbit</td>
            <td>:</td>
            <td>{{ $buku->tahun_terbit }}</td>
        </tr>
        <tr>
            <td>Penerbit</td>
            <td>:</td>
            <td>{{ $buku->penerbit->nama_penerbit }}</td>
        </tr>
        <tr>
            <td>Kategori</td>
            <td>:</td>
            <td>{{ $buku->kategori->nama_kategori }}</td>
        </tr>
    </tbody>
</table>

@include('layout.footer')
