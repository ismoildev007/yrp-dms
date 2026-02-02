@extends('layouts.dashboard')

@section('title', 'Yangi mijoz')

@section('content')
    <style>
        .page-header {
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .breadcrumb {
            font-size: 14px;
            color: #6b7280;
        }

        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            max-width: 600px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: #374151;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
            margin-left: 12px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .form-help {
            font-size: 13px;
            color: #6b7280;
            margin-top: 4px;
        }
    </style>

    <div class="page-header">
        <h1 class="page-title">Yangi mijoz qo'shish</h1>
        <div class="breadcrumb">
            <a href="{{ route('customers.index') }}">Mijozlar</a> / Yangi
        </div>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('customers.store') }}">
            @csrf

            <div class="form-group">
                <label for="name" class="form-label">Ism *</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}"
                    placeholder="Mijoz ismi" required autofocus>
                @error('name')
                    <div class="form-help" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone" class="form-label">Telefon raqam *</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}"
                    placeholder="+998901234567" required>
                <div class="form-help">Format: +998XXXXXXXXX</div>
                @error('phone')
                    <div class="form-help" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="initial_debt" class="form-label">Boshlang'ich qarz (ixtiyoriy)</label>
                <input type="number" id="initial_debt" name="initial_debt" class="form-control"
                    value="{{ old('initial_debt', 0) }}" placeholder="0" min="0" step="0.01">
                <div class="form-help">Agar mijozning avvaldan qarzi bo'lsa, bu yerga kiriting</div>
                @error('initial_debt')
                    <div class="form-help" style="color: #dc2626;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Saqlash
                </button>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">
                    Bekor qilish
                </a>
            </div>
        </form>
    </div>
@endsection