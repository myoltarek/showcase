@extends('layouts.auth')

@section('content')
<div class="container-fluid">
    <div class="row align-items-center" style="height: 100vh;">
        <div class="col-md-9">
            <img class="img-fluid" src="{{ asset('assets/img/login_bg.png') }}" alt="Logo">
        </div>
        <div class="col-md-3">
            <div class="card shadow">
                <h5 class="card-header bg-white text-center fw-semibold">{{ __('MYOL SHOWCASE') }}</h5>

                <div class="card-body py-3">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        @php
                            $users = DB::table('users')->get(['name','email']);
                        @endphp
                        <div class="row ">
                            <div class="col-md-12">
                                <label for="user" class="col-form-label text-md-end">Select User</label>
                                <select id="user" class="form-select">
                                    <option value="">-- Select User --</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->email }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-md-12">
                                <label for="email" class="col-form-label text-md-end">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row  mb-2">


                            <div class="col-md-12">
                                <label for="password" class="col-form-label text-md-end">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary ">
                                    {{ __('Login') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#user').on('change', function() {
                var email = $(this).val();
                $('#email').val(email);
            });
        });
    </script>
@endpush
