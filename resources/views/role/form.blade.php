@extends('layouts.app')

@section('title', $site_title)

@push('styles')
<style>
    .page-title{
        font-weight: 700;
    }

    .select-all-box{
        background: linear-gradient(135deg,#4f46e5,#6366f1);
        color: #fff;
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .permission-wrapper{
        border: 1px solid #e9ecef;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
    }

    .permission-row{
        display: flex;
        border-bottom: 1px solid #f1f1f1;
    }

    .permission-row:last-child{
        border-bottom: none;
    }

    .module-name{
        width: 25%;
        padding: 14px 16px;
        background: #f8fafc;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        border-right: 1px solid #eee;
    }

    .permission-list{
        width: 75%;
        padding: 10px 16px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .perm-item{
        display: flex;
        align-items: center;
        background: #fff;
        border: 1px solid #e9ecef;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 13px;
        transition: .2s;
    }

    .perm-item:hover{
        background: #f1f5f9;
    }

    .perm-item input{
        margin-right: 6px;
        cursor: pointer;
    }

    .perm-item label{
        margin: 0;
        cursor: pointer;
    }

    .submit-btn{
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-12">

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0">
                <h4 class="mb-0 page-title">{{ $title }}</h4>
            </div>

            <div class="card-body">

                <form action="{{ isset($role) ? route('role.update', $role->id) : route('role.store') }}" method="POST">
                    @csrf

                    @isset($role)
                        @method('PUT')
                    @endisset

                    {{-- ROLE NAME --}}
                    <div class="mb-3">
                        <x-form.inputbox
                            name="name"
                            labelName="Role Name"
                            required="required"
                            value="{{ $role->name ?? '' }}"
                            placeholder="Enter role name"
                            error="name"
                        />
                    </div>

                    {{-- SELECT ALL --}}
                    @php
                        $all_count = isset($role) ? DB::table('permissions')->count() : 0;
                    @endphp

                    <div class="select-all-box">
                        <input type="checkbox" id="all"
                            @isset($role)
                                {{ $all_count == $role->permissions->count() ? 'checked' : '' }}
                            @endisset
                        >
                        <label for="all" class="mb-0">Select All Permissions</label>
                    </div>

                    @error('permission')
                        <small class="text-danger d-block mb-3">{{ $message }}</small>
                    @enderror

                    {{-- PERMISSION LIST --}}
                    <div class="permission-wrapper">

                        @forelse ($modules as $module)

                            <div class="permission-row">

                                {{-- LEFT MODULE NAME --}}
                                <div class="module-name">
                                    {{ $module->name }}
                                </div>

                                {{-- RIGHT PERMISSIONS --}}
                                <div class="permission-list">

                                    @foreach ($module->permissions as $permission)

                                        <div class="perm-item">

                                            <input
                                                type="checkbox"
                                                class="permission-checkbox"
                                                name="permission[]"
                                                value="{{ $permission->id }}"
                                                id="perm-{{ $permission->id }}"

                                                @isset($role)
                                                    @foreach ($role->permissions as $r_permission)
                                                        {{ $r_permission->id == $permission->id ? 'checked' : '' }}
                                                    @endforeach
                                                @endisset
                                            >

                                            <label for="perm-{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        @empty

                            <div class="p-3 text-center text-muted">
                                No modules found
                            </div>

                        @endforelse

                    </div>

                    {{-- SUBMIT --}}
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary btn-sm submit-btn">
                            <i class="fas fa-save"></i>
                            Submit
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).on('click', '#all', function () {
        $('.permission-checkbox').prop('checked', this.checked);
    });
</script>
@endpush
