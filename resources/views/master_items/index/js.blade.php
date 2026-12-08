<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
        });
        getData();
    });

    $('.btn-get-data').click(function() {
        getData();
    });

    // Tombol Hapus - pakai cara ini, jangan pakai @csrf di dalam string
    $(document).on('click', '.btn-delete', function() {
        if(!confirm('Yakin hapus?')) return;

        var id = $(this).data('id');
        var token = $('meta[name="csrf-token"]').attr('content');

        var form = $('<form method="POST" action="/master-items/' + id + '"></form>');
        form.append('<input type="hidden" name="_token" value="' + token + '">');
        form.append('<input type="hidden" name="_method" value="DELETE">');
        $('body').append(form);
        form.submit();
    });

    function getData(){
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{ url("master-items/search") }}',
            dataType: 'json',
            data: {
                kode: $('#filter-kode').val(),
                nama: $('#filter-nama').val(),
                hargamin: $('#filter-harga-min').val(),
                hargamax: $('#filter-harga-max').val(),
            },
            success: function(results) {
                $.each(results.data, function(index, item) {
                    var harga_jual = Math.round(item.harga_beli + item.harga_beli * item.laba / 100);

                    var viewBtn = '<a href="/master-items/view/' + item.kode + '" class="btn btn-sm btn-primary">View</a>';
                    var editBtn = '<a href="/master-items/form/edit/' + item.id + '" class="btn btn-sm btn-warning">Edit</a>';
                    var deleteBtn = '<button class="btn btn-sm btn-danger btn-delete" data-id="' + item.id + '">Hapus</button>';

                    dataTableObj.row.add([
                        item.kode,
                        item.nama,
                        item.jenis,
                        item.harga_beli,
                        harga_jual,
                        item.supplier,
                        viewBtn + ' ' + editBtn + ' ' + deleteBtn
                    ]).draw(false);
                });
                $('#loading-filter').hide();
            },
            error: function() {
                alert('Terjadi kesalahan server, tidak dapat mengambil data');
                $('#loading-filter').hide();
            }
        });
    }
</script>