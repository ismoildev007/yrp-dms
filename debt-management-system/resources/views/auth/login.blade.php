@extends('layouts.app')

@section('title', 'Kirish - Debt Management')

@section('content')
    <div class="container">
        <div class="card" style="max-width: 450px; margin: 0 auto;">
            <div class="card-header">
                <h1>🏦 Debt Management</h1>
                <p>Qarzlarni boshqarish tizimi</p>
            </div>

            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="telegram_id" class="form-label">Telegram ID</label>
                        <input type="text" id="telegram_id" name="telegram_id" class="form-control"
                            value="{{ old('telegram_id') }}" placeholder="123456789" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Parol</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="••••••••"
                            required>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-group">
                            <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label for="remember">Meni eslab qol</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Kirish
                    </button>
                </form>

                <div style="margin-top: 24px; text-align: center; font-size: 13px; color: #6b7280;">
                    <p>Default: telegram_id = <code>123456789</code>, password = <code>password</code></p>
                </div>
            </div>
        </div>
    </div>
@endsection