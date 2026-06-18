@include('layout.header')

<h3>Data Penerbit</h3>

<a href="{{ route('penerbit.create') }}" class="btn btn-success" style="margin-bottom: 15px;">
    + Tambah Penerbit
</a>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Penerbit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($allPenerbit as $key => $r)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $r->nama_penerbit }}</td>
            <td class="action-btn">

                <a href="{{ route('penerbit.show', $r->id) }}" 
                   class="btn btn-primary">Detail</a>

                <a href="{{ route('penerbit.edit', $r->id) }}" 
                   class="btn btn-warning">Edit</a>

                <form action="{{ route('penerbit.destroy', $r->id) }}" 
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
