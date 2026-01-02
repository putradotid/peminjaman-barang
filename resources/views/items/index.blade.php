<h1>Daftar Barang</h1>

<a href="{{ route('items.create') }}">Tambah Barang</a>

<ul>
@foreach ($items as $item)
    <li>
        {{ $item->name }} - Stok: {{ $item->stock }}
        <a href="{{ route('items.edit', $item) }}">Edit</a>
        <form action="{{ route('items.destroy', $item) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    </li>
@endforeach
</ul>
