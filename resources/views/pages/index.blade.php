public function index()
{
    $data_toko = [
        'nama_toko' => 'Tulis Nama Kamu',
        'alamat_toko' => 'Jl. Terus Jadian Kagak',
        'status_toko' => 'Belum Pasti'
    ];

    // Mengambil data produk
    $data_product = Product::orderBy('id_product', 'desc')->paginate(10);

    // Mengambil data kategori
    $kategori = CategoryProduct::paginate(10);

    return view('pages.product.show', [
        'data_toko' => $data_toko,
        'data_produk' => $data_product,
        'kategori' => $kategori,
    ]);
}
