@extends('layouts.app')
@section('title', $site_title)
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header py-2 bg-white">
                    <h4 class="mb-0 cd-title d-flex align-items-center justify-content-between">{{ $title }}
                        @permission('app.role.create')
                        <a href="{{ route('role.create') }}" type="button" class="btn btn-sm btn-primary rounded-0"><i class="fas fa-plus fa-sm"></i> Add Role</a>
                        @endpermission
                    </h4>
                </div>
                <div class="card-body">
                    <table class="table table-bordered w-100 table-sm table-hover table-striped" id="role-datatable">
                        <thead>
                            {{-- @permission('app.role.bulk-delete')
                            <th>
                                <div class="form-checkbox">
                                    <input type="checkbox" class="form-check-input" id="select_all" onclick="select_all()">
                                    <label class="form-check-label" for="select_all"></label>
                                </div>
                            </th>
                            @endpermission --}}
                            <th>SL</th>
                            <th>Name</th>
                            <th>Permission</th>
                            <th>Created by</th>
                            <th>Created at</th>
                            @if (Gate::allows('app.role.edit') || Gate::allows('app.role.delete'))
                            <th class="text-end">Action</th>
                            @endif
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        table = $('#role-datatable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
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
                url: "{{ route('role.index') }}",
                type: "GET",
                dataType: "JSON",
                data: function(d) {
                    d._token = _token;
                    d.search_text = $('input[name="search_here"]').val();
                },
            },
            columns: [
                {data: 'DT_RowIndex'},
                {data: 'name'},
                {data: 'permission_count'},
                {data: 'created_by'},
                {data: 'created_at'},
                @if (Gate::allows('app.role.edit') || Gate::allows('app.role.delete'))
                {data: 'action'},
                @endif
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
                        <button type='button' style='min-width: 110px;' class='btn btn-sm btn-danger d-none rounded-0 delete_btn ms-2 px-3' onclick='multi_delete()'>Bulk Delete</button>

                        <input name='search_here' class='form-control form-control-sm ms-2' placeholder="Name Search Here..." autocomplete="off"/>
                    </div>`,
            }
        });

        // single delete
        $(document).on('click', '.delete_data', function () {
            let id = $(this).data('id');
            let name = $(this).data('name');
            let row = table.row($(this).parent('tr'));
            let url = "{{ route('role.delete') }}";
            delete_data(id,url,row,name);
        });

    </script>
@endpush
