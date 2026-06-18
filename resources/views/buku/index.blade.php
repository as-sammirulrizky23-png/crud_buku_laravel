@include('layout.header')

<h3>Data Buku</h3>

<a href="{{ route('buku.create') }}" class="btn btn-success" style="margin-bottom: 15px;">
    + Tambah Buku
</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Pengarang</th>
            <th>Tahun</th>
            <th>Penerbit</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($allBuku as $key => $r)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $r->judul }}</td>
            <td>{{ $r->pengarang }}</td>
            <td>{{ $r->tahun_terbit }}</td>

            <td>{{ $r->penerbit->nama_penerbit ?? '-' }}</td>
            <td>{{ $r->kategori->nama_kategori ?? '-' }}</td>

            <td class="action-btn">

                <a href="{{ route('buku.show', $r->id) }}" 
                   class="btn btn-primary">Detail</a>

                <a href="{{ route('buku.edit', $r->id) }}" 
                   class="btn btn-warning">Edit</a>

                <form action="{{ route('buku.destroy', $r->id) }}" 
                      method="POST" 
                      style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="btn btn-danger"
                            onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@include('layout.footer')
