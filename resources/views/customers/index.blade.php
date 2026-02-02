@extends('layouts.dashboard')

@section('title', 'Mijozlar')

@section('content')
    <style>
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #111827;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            font-size: 14px;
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

        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-secondary {
            background: #6b7280;
            color: white;
        }

        .search-box {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .search-form {
            display: flex;
            gap: 12px;
            align-items: end;
        }

        .form-group {
            flex: 1;
            margin: 0;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 14px;
            color: #374151;
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .table-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        .table thead {
            background: #f9fafb;
        }

        .table th {
            text-align: left;
            padding: 16px;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            border-bottom: 2px solid #e5e7eb;
        }

        .table td {
            padding: 16px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .empty-state {
            text-align: center;
            padding: 64px 24px;
            color: #6b7280;
        }

        .empty-state-icon {
            font-size: 64px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .page-title {
                font-size: 22px;
            }

            .btn-primary {
                width: 100%;
            }

            .search-box {
                padding: 16px;
            }

            .search-form {
                flex-direction: column;
            }

            .form-group {
                width: 100% !important;
                flex: none !important;
            }

            .form-control {
                font-size: 16px;
                /* Prevents zoom on iOS */
            }

            .btn {
                width: 100%;
                padding: 14px 20px;
                font-size: 16px;
            }

            .table {
                font-size: 13px;
            }

            .table th,
            .table td {
                padding: 12px 8px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 6px;
            }

            .btn-sm {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .page-title {
                font-size: 20px;
            }

            .search-box {
                padding: 12px;
            }

            .table {
                font-size: 12px;
            }

            .badge {
                font-size: 11px;
                padding: 3px 8px;
            }
        }
    </style>

    <div class="page-header">
        <h1 class="page-title">Mijozlar</h1>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            ➕ Yangi mijoz
        </a>
    </div>

    <div class="search-box">
        <form method="GET" action="{{ route('customers.index') }}" class="search-form">
            <div class="form-group">
                <label for="search" class="form-label">Qidirish</label>
                <input type="text" id="search" name="search" class="form-control" placeholder="Ism yoki telefon raqam..."
                    value="{{ request('search') }}">
            </div>
            <div class="form-group" style="flex: 0 0 200px;">
                <label for="filter" class="form-label">Filter</label>
                <select name="filter" id="filter" class="form-control">
                    <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>Barchasi</option>
                    <option value="with_debt" {{ request('filter') == 'with_debt' ? 'selected' : '' }}>Qarzorlar</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Qidirish</button>
        </form>
    </div>

    <div class="card">
        @if($customers->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">👥</div>
                <h3>Mijozlar yo'q</h3>
                <p>Yangi mijoz qo'shish uchun yuqoridagi tugmani bosing</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ism</th>
                            <th>Telefon</th>
                            <th>Qarz</th>
                            <th>Yaratilgan</th>
                            <th>Amallar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $customer)
                            <tr>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->phone }}</td>
                                <td>
                                    @if($customer->hasDebt())
                                        <span class="badge badge-danger">{{ $customer->formatted_debt }}</span>
                                    @else
                                        <span class="badge badge-success">Qarz yo'q</span>
                                    @endif
                                </td>
                                <td>{{ $customer->created_at->format('d.m.Y') }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-primary">
                                            Ko'rish
                                        </a>
                                        <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                                            style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Ishonchingiz komilmi?')">
                                                O'chirish
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($customers->hasPages())
                <div style="padding: 20px;">
                    {{ $customers->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection