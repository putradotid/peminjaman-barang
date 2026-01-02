<h1>Tambah Barang</h1>

<form method="POST" action="{{ route('items.store') }}">
    @csrf
    <input name="name" placeholder="Nama barang">
    <input name="stock" type="number" placeholder="Stok">
    <textarea name="description"></textarea>
    <button type="submit">Simpan</button>
</form>
