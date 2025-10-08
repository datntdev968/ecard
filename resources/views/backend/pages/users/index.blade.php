@extends('backend.app')

@section('content')
    <x-breadcrumb :items="$items" />

    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="ibox">
            <div class="ibox-title">
                <div class="row">
                    <div class="col-sm-6">

                        <div class="row">
                            <div class="col-md-6">

                                <div class="input-group" style="max-width: 300px;">
                                    <input type="text" id="searchText" class="form-control input-sm"
                                        placeholder="Tìm theo email...">
                                    <span class="input-group-btn">
                                        <button type="button" id="btnSearch" class="btn btn-sm btn-primary">
                                            <i class="fa fa-search"></i> Tìm
                                        </button>
                                    </span>
                                </div>

                            </div>

                            <div class="col-md-3">
                                <button type="button" id="btnDeleteSelected" class="btn btn-sm btn-danger ms-2 d-none">
                                    <i class="fa fa-trash"></i> Xóa đã chọn
                                </button>
                            </div>


                        </div>

                    </div>
                    <div class="col-sm-6 text-right">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-success"><i
                                class="fa fa-plus me-1"></i>Tạo mới</a>
                    </div>
                </div>
            </div>

            <div id="users-table">

            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-show-pass" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Xem mật khẩu</h4>
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <p id="show-password"></p>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            let debounceTimer = null;

            function fetchUsers(page = 1, searchText = '') {

                $.ajax({
                    url: '{{ route('admin.users.ajax-list') }}',
                    method: 'GET',
                    data: {
                        page,
                        searchText
                    },
                    beforeSend: () => {
                        $("#loadingOverlay").show();
                    },
                    success: (res) => {
                        $('#users-table').html(res.html)
                    },
                    error: (xhr) => {
                        datgin.error(xhr.responseJSON?.message ||
                            'Đã có lỗi xảy ra, Vui lòng thử lại sau!')
                    },
                    complete: function() {
                        $("#loadingOverlay").hide();
                    },
                })

            }

            fetchUsers()

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();

                // Lấy page từ URL trong link (vd: ?page=2)
                const page = $(this).attr('href').split('page=')[1];

                // Nếu có ô tìm kiếm
                const searchText = $('#searchText').val();

                // Gọi lại AJAX
                fetchUsers(page, searchText);
            });

            $('#searchText').on('keyup', function() {
                const searchText = $(this).val().trim();

                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    fetchUsers(1, searchText);
                }, 500);
            });

            $(document).on('click', '.btn-show-pass', function() {
                const plainPassword = $(this).data('plain_password')
                $('#show-password').text(plainPassword)
                $('#modal-show-pass').modal('show')
            })

            $(document).on('click', '.btn-delete', function() {
                Swal.fire({
                    title: "Bạn có chắc chắn?",
                    text: "Hành động này sẽ xóa dữ liệu và không thể khôi phục!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Vâng, xóa đi!",
                    cancelButtonText: "Hủy"
                }).then((result) => {
                    if (result.isConfirmed) {
                        const id = $(this).data('id');

                        $.ajax({
                            url: '{{ route('admin.users.destroy', '__id__') }}'.replace(
                                '__id__', id),
                            method: 'DELETE',
                            success: (res) => {
                                fetchUsers()
                                datgin.success(res.message)
                            },
                            error: (xhr) => {
                                datgin.error(xhr.responseJSON?.message ||
                                    'Đã có lỗi xảy ra. Vui lòng thử lại sau!')
                            }
                        })
                    }
                });
            })

            initBulkDelete('{{ route('admin.users.multiple-destroy') }}', fetchUsers)
        })
    </script>
@endpush
