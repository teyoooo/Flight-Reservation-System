@extends('layout')
@section('title', 'login')
@section('content')

<div class="container">

    <div class="mt-5">

        @if($errors->any())
            <div class="col-12">
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger">{{$error}}</div>
                @endforeach
            </div>
        @endif

        @if(session()->has('error'))
            <div class="alert alert-danger">{{session('error')}}</div>
        @endif

        @if(session()->has('success'))
            <div class="alert alert-success">{{session('success')}}</div>
        @endif

    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card mt-5">
                <div class="bg-white shadow border-0 rounded border-light p-4 p-lg-5 w-100 fmxw-500">
                    <div class="text-center text-md-center mb-4 mt-md-0">
                        <h1 class="mb-0 h3">Login</h1>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('login.post') }}" class="text-center">
                            @csrf

                            <div class="mb-3 row">
                                <label for="email" class="col-sm-3 col-form-label text-start">{{ __('Email address') }}</label>
                                <div class="col-sm-9">
                                    <input id="email" type="email" class="form-control" name="email" required autocomplete="email" autofocus>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <label for="password" class="col-sm-3 col-form-label text-start">{{ __('Password') }}</label>
                                <div class="col-sm-9">
                                    <input id="password" type="password" class="form-control" name="password" required autocomplete="current-password">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">{{ __('Login') }}</button>

                        </form>
                    </div>

                    <div class="card-footer text-center">
                        <p>Don't have an account? <a href="{{ route('registration') }}"><br>Sign Up</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
