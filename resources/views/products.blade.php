@extends('layouts.master')

@section('title', 'Manajemen Produk')

@section('content')
    <h3 class="mb-4">Manajemen Produk</h3>
    
    <button class="btn btn-primary mb-3" id="addProductBtn">
        Tambah Produk
    </button>

    <table id="products-table" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>SKU</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            </tbody>
    </table>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            var table = $('#products-table').DataTable({
                ajax: {
                    url: '/api/products',
                    dataSrc: 'data'
                },
                columns: [
                    { data: 'id' },
                    { data: 'sku' },
                    { data: 'name' },
                    { data: 'price' },
                    { data: 'stock' },
                    { 
                        data: 'is_active',
                        render: function(data, type, row) {
                            return (data == 1) ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>';
                        }
                    },
                    { 
                        data: null, 
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            let editBtn = `<button class="btn btn-sm btn-warning me-1 edit-btn" data-id="${row.id}">Edit</button>`;
                            let deleteBtn = `<button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Hapus</button>`;
                            return editBtn + deleteBtn;
                        }
                    }
                ]
            });
            $('#addProductBtn').on('click', function() {
                $('#productForm').trigger('reset'); 
                $('#productModalLabel').text('Tambah Produk Baru');
                $('#product_id').val(''); 
                $('#productModal').modal('show');
            });
            $('#products-table tbody').on('click', '.edit-btn', function() {
                var id = $(this).data('id');
                $.ajax({
                    url: '/api/products/' + id,
                    type: 'GET',
                    success: function(response) {
                        let product = response.data;
                        $('#productModalLabel').text('Edit Produk');
                        $('#product_id').val(product.id);
                        $('#sku').val(product.sku);
                        $('#name').val(product.name);
                        $('#description').val(product.description);
                        $('#price').val(product.price);
                        $('#stock').val(product.stock);
                        $('#is_active').val(product.is_active);
                        $('#productModal').modal('show');
                    }
                });
            });

            $('#productForm').on('submit', function(e) {
                e.preventDefault(); 
                var formData = $(this).serialize();
                var productId = $('#product_id').val(); 
                var ajaxUrl = '/api/products';
                var ajaxType = 'POST';

                if (productId) {
                    ajaxUrl = '/api/products/' + productId;
                    ajaxType = 'PUT';
                }

                $('#saveBtn').text('Menyimpan...').attr('disabled', true);

                $.ajax({
                    url: ajaxUrl,
                    type: ajaxType,
                    data: formData,
                    success: function(response) {
                        $('#productModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        table.ajax.reload();
                    },
                    error: function(xhr) {},
                    complete: function() {
                        $('#saveBtn').text('Simpan').attr('disabled', false);
                    }
                });
            });

            $('#products-table tbody').on('click', '.delete-btn', function() {
                var id = $(this).data('id');

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang sudah dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        
                        $.ajax({
                            url: '/api/products/' + id, 
                            type: 'DELETE', 
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                                table.ajax.reload();
                            },
                            error: function(xhr) {
                            }
                        });
                    }
                });
            });

        });
    </script>
@endpush


<div class="modal fade" id="productModal" tabindex="-1" aria-labelledby="productModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalLabel">Tambah Produk Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="productForm">
                <div class="modal-body">
                    <input type="hidden" id="product_id" name="id">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sku" class="form-label">SKU (Opsional)</label>
                            <input type="text" class="form-control" id="sku" name="sku">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Produk*</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">Harga*</label>
                            <input type="number" class="form-control" id="price" name="price" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="stock" class="form-label">Stok*</label>
                            <input type="number" class="form-control" id="stock" name="stock" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="is_active" class="form-label">Status*</label>
                            <select class="form-select" id="is_active" name="is_active" required>
                                <option value="1" selected>Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="saveBtn">Simpan</button>
                </div>
            </form>
            </div>
    </div>
</div>