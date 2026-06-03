@extends('layouts.app')
@section('title', $site_title)
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header py-2 bg-white">
                    <h4 class="mb-0 cd-title d-flex align-items-center justify-content-between">{{ $title }}
                        @permission('app.user.create')
                        <button type="button" class="btn btn-sm btn-primary rounded-0" onclick="showUserFormModal('Add New', 'Save')"><i class="fas fa-plus fa-sm"></i> Add User</button>
                        @endpermission
                    </h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered w-100 table-sm table-hover table-striped" id="user-datatable">
                            <thead>
                                <th>SL</th>
                                {{-- <th>Avatar</th> --}}
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                {{-- <th>Mobile no</th>
                                <th>Created by</th> --}}
                                <th>Created at</th>
                                @if (Gate::allows('app.user.view') || Gate::allows('app.user.edit') || Gate::allows('app.user.delete'))
                                <th>Action</th>
                                @endif
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('user.modal')
    @include('user.view')
@endsection

@push('scripts')
    <script>
        table = $('#user-datatable').DataTable({
            processing: true,
            serverSide: true,
            responsive: false,
            order: [], //Initial no order
            bInfo: true, //TO show the total number of data
            bFilter: false, //For datatable default search box show/hide
            ordering: false,
            lengthMenu: [
                [5, 10, 15, 25, 50, 100, -1],
                [5, 10, 15, 25, 50, 100, "All"]
            ],
            pageLength: 10, //number of data show per page
            ajax: {
                url: "{{ route('user.index') }}",
                type: "GET",
                dataType: "JSON",
                data: function(d) {
                    d._token = _token;
                    d.search = $('input[name="search_here"]').val();
                },
            },
            columns: [
                {data: 'DT_RowIndex'},
                // {data: 'avatar'},
                {data: 'name'},
                {data: 'email'},
                {data: 'role_name'},
                // {data: 'mobile_no'},
                // {data: 'created_by'},
                {data: 'created_at'},
                @if (Gate::allows('app.user.view') || Gate::allows('app.user.edit') || Gate::allows('app.user.delete'))
                {data: 'action'},
                @endpermission
            ],
            language: {
                processing: '<img src="{{ asset("assets/img/table-loading.svg") }}">',
                emptyTable: '<strong class="text-danger">No Data Found</strong>',
                infoEmpty: '',
                zeroRecords: '<strong class="text-danger">No Data Found</strong>',
                oPaginate: {
                    sPrevious: "Previous", // This is the link to the previous page
                    sNext: "Next", // This is the link to the next page
                },
                lengthMenu: `<div class='d-flex align-items-center w-100 justify-content-between'>_MENU_
                        <button type='button' style='min-width: 110px;' class='btn btn-sm btn-danger d-none rounded-0 delete_btn ml-2 px-3' onclick='multi_delete()'>Bulk Delete</button>

                        <input name='search_here' class='form-control form-control-sm ms-2' placeholder="Name, Email, Role Search Here..." autocomplete="off"/>
                    </div>`,
            }
        });

        @permission('app.user.create')
        // user modal
        function showUserFormModal(modal_title, btn_text) {
            $('#store_or_update_form')[0].reset();
            $('#store_or_update_form #update_id').val('');
            $('#store_or_update_form').find('.is-invalid').removeClass('is-invalid');
            $('#store_or_update_form').find('.error').remove();
            let showModal = new bootstrap.Modal(document.getElementById('store_or_update_modal'), {
                keyboard: false,
                backdrop: 'static'
            });
            showModal.show();
            $('#store_or_update_modal .modal-title').html(modal_title);
            $('#store_or_update_modal #save-btn').html('<span></span> '+btn_text);
        }
        @endpermission

        @if (Gate::allows('app.user.create') || Gate::allows('app.user.edit'))
        // save user
        $(document).on('click', '#save-btn', function () {
            var form_data = document.getElementById('store_or_update_form');
            var form = new FormData(form_data);
            let url = "{{ route('user.store.or.update') }}";
            let id = $('#update_id').val();
            let method;
            if (id) {
                method = 'update';
            } else {
                method = 'add';
            }
            $.ajax({
                url: url,
                type: "POST",
                data: form,
                dataType: "JSON",
                contentType: false,
                processData: false,
                cache: false,
                beforeSend: function(){
                    $('#save-btn span').addClass('spinner-border spinner-border-sm text-light');
                },
                complete: function(){
                    $('#save-btn span').removeClass('spinner-border spinner-border-sm text-light');
                },
                success: function (data) {
                    $('#store_or_update_form').find('.is-invalid').removeClass('is-invalid');
                    $('#store_or_update_form').find('.error').remove();
                    if (data.status == false) {
                        $.each(data.errors, function (key, value) {
                            $('#store_or_update_form input#' + key).addClass('is-invalid');
                            $('#store_or_update_form textarea#' + key).addClass('is-invalid');
                            $('#store_or_update_form select#' + key).parent().addClass('is-invalid');
                            if(key == 'password' || key == 'password_confirmation'){
                                $('#store_or_update_form #' + key).parents('.form-group').append(
                                '<small class="error text-danger">' + value + '</small>');
                            }else{
                                $('#store_or_update_form #' + key).parent().append(
                                '<small class="error text-danger">' + value + '</small>');
                            }

                        });
                    } else {
                        notification(data.status, data.message);
                        if (data.status == 'success') {
                            if (method == 'update') {
                                table.ajax.reload(null, false);
                            } else {
                                table.ajax.reload();
                            }
                            $('#store_or_update_modal').modal('hide');
                        }
                    }

                },
                error: function (xhr, ajaxOption, thrownError) {
                    console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
                }
            });
        });
        @endif

        @permission('app.user.edit')
        // edit user
        $(document).on('click', '.edit_data', function () {
            let id = $(this).data('id');
            $('#store_or_update_form')[0].reset();
            $('#store_or_update_form .select').val('');
            $('#store_or_update_form').find('.is-invalid').removeClass('is-invalid');
            $('#store_or_update_form').find('.error').remove();
            if (id) {
                $.ajax({
                    url: "{{ route('user.edit') }}",
                    type: "POST",
                    data: { id: id,_token: _token},
                    dataType: "JSON",
                    success: function (data) {
                        $('#store_or_update_form #update_id').val(data.data.id);
                        $('#store_or_update_form #name').val(data.data.name);
                        $('#store_or_update_form #email').val(data.data.email);
                        $('#store_or_update_form #role_id').val(data.data.role_id);
                        $('#store_or_update_form #old_image').val(data.data.avatar);
                        $('#password, #password_confirmation').parents().children('label').removeClass('required');

                        let showModal = new bootstrap.Modal(document.getElementById('store_or_update_modal'), {
                            keyboard: false,
                            backdrop: 'static'
                        });
                        showModal.show();
                        $('#store_or_update_modal .modal-title').html(
                            '<span>Edit ' + data.data.name + '</span>');
                        $('#store_or_update_modal #save-btn').text('Update');

                    },
                    error: function (xhr, ajaxOption, thrownError) {
                        console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
                    }
                });
            }
        });
        @endpermission

        @permission('app.user.view')
        // view user
        $(document).on('click', '.view_data', function () {
            let id = $(this).data('id');
            if (id) {
                $.ajax({
                    url: "{{ route('user.view') }}",
                    type: "POST",
                    data: { id: id,_token: _token},
                    success: function (data) {
                        $('#view_modal .user-details').html();
                        $('#view_modal .user-details').html(data);
                        $('#view_modal').modal({
                            keyboard: false,
                            backdrop: 'static',
                        });
                        $('#view_modal .modal-title').html('User Details');
                    },
                    error: function (xhr, ajaxOption, thrownError) {
                        console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
                    }
                });
            }
        });
        @endpermission

        @permission('app.user.delete')
        // single delete
        $(document).on('click', '.delete_data', function () {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let row = table.row($(this).parent('tr'));
            let url = "{{ route('user.delete') }}";
            delete_data(id,url,row,name);
        });
        @endpermission


    </script>
@endpush
