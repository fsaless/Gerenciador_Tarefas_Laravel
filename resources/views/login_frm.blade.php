@extends('templates/login_layout')

@section('content')

    <div class="login-wrapper">
        <div class="login-box">

            <h3 class="text-center">LOGIN</h3>
            <hr>
            <form action="{{ route('login_submit') }}" method="post">
                @csrf <!-- Token de segurança -->
                <div class="mb-3">
                    <label for="text_username" class="form-label">Usuario</label>
                    <input type="text" name="text_username" id="text_username" class="form-control" placeholder="Usuario" required value="{{ old('text_username') }}">
                    @error('text_username')
                        <div class="text-warning">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="text_password" class="form-label">Senha</label>
                    <input type="password" name="text_password" id="text_password" class="form-control"placeholder="Senha" required value="{{ old('text_password') }}">
                    @error('text_password')
                        <div class="text-warning">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-dark w-100">Entrar</button>
                </div>
            </form>

        </div>
    </div>


@endsection
