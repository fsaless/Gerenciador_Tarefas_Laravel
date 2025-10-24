@extends('templates/login_layout')

@section('content')
    <div class="login-wrapper">
        <div class="login-box">

            <h3 class="text-center">Login</h3>
            <hr>
            <form action="{{ route('new_user_submit') }}" method="post">
                @csrf
                <div class="mb-3">
                    <label for="text_username" class="form-label">Usuário</label>
                    <input type="text" name="text_username" id="text_username" class="form-control" placeholder="Usuário"
                        required value="{{ old('text_username') }}">
                    @error('text_username')
                        <div class="text-warning">{{ $errors->get('text_username')[0] }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="text_password" class="form-label">Senha</label>
                    <input type="password" name="text_password" id="text_password" class="form-control" placeholder="Senha"
                        require value="{{ old('text_password') }}">
                    @error('text_password')
                        <div class="text-warning">{{ $errors->get('text_password')[0] }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="repete_text_password" class="form-label">Comfrmação de senha</label>
                    <input type="password" name="repete_text_password" id="repete_text_password" class="form-control" placeholder="Senha"
                        require value="{{ old('repete_text_password') }}">
                    @error('repete_text_password')
                        <div class="text-warning">{{ $errors->get('repete_text_password')[0] }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-dark w-100">Entrar</button>
                </div>

                <div class=" mt-4 text-center flex-column " >
                    <div>
                        <a href="{{route('new_user')}}" class="text-white text-decoration-none links-login">Já tenho conta</a>
                    </div>

                    <div>
                        <a href="" class="text-white text-decoration-none links-login">Esqueci a senha</a>
                    </div>
                </div>

                @if (session()->has('login_error'))
                    <div class="aler alert-danger text-center p-1">
                        {{ session()->get('login_error') }}
                    </div>
                @endif

            </form>
        </div>
    </div>
@endsection
