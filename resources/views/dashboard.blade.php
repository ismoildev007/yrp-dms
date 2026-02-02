@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .stat-label {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: #111827;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #111827;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            margin-bottom: 24px;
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

        .table th {
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid #e5e7eb;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-danger {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #6b7280;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
                margin-bottom: 24px;
            }

            .stat-card {
                padding: 20px;
            }

            .stat-icon {
                font-size: 28px;
            }

            .stat-value {
                font-size: 24px;
            }

            .card {
                padding: 16px;
                margin-bottom: 16px;
            }

            .section-title {
                font-size: 18px;
            }

            .table {
                font-size: 13px;
            }

            .table th,
            .table td {
                padding: 10px 8px;
            }
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 22px !important;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-icon {
                font-size: 24px;
            }

            .stat-value {
                font-size: 20px;
            }

            .section-title {
                font-size: 16px;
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

    <h1 style="font-size: 28px; font-weight: 700; margin-bottom: 32px; color: #111827;">
        Dashboard
    </h1>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-label">Jami mijozlar</div>
            <div class="stat-value">{{ $totalCustomers }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">💰</div>
            <div class="stat-label">Jami qarz</div>
            <div class="stat-value">{{ number_format($totalDebt, 0, '.', ' ') }} so'm</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-label">Qarzorlar soni</div>
            <div class="stat-value">{{ $topDebtors->count() }}</div>
        </div>
    </div>

    <div class="card">
        <h2 class="section-title">Oxirgi tranzaksiyalar</h2>

        @if($recentTransactions->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <p>Hali tranzaksiyalar yo'q</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sana</th>
                            <th>Mijoz</th>
                            <th>Amal</th>
                            <th>O'zgarish</th>
                            <th>Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentTransactions as $transaction)
                            <tr>
                                <td>{{ $transaction->created_at->format('d.m.Y H:i') }}</td>
                                <td>{{ $transaction->customer->name }}</td>
                                <td>
                                    <span class="badge badge-{{ $transaction->action_type->color() }}">
                                        {{ $transaction->action_type->label() }}
                                    </span>
                                </td>
                                <td>{{ $transaction->formatted_change }}</td>
                                <td>{{ $transaction->admin->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card">
        <h2 class="section-title">Eng katta qarzorlar</h2>

        @if($topDebtors->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">✅</div>
                <p>Qarzorlar yo'q</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Mijoz</th>
                            <th>Telefon</th>
                            <th>Qarz</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topDebtors as $debtor)
                            <tr>
                                <td>{{ $debtor->name }}</td>
                                <td>{{ $debtor->phone }}</td>
                                <td style="font-weight: 600; color: #dc2626;">{{ $debtor->formatted_debt }}</td>
                                <td>
                                    <a href="{{ route('customers.show', $debtor) }}"
                                        style="color: #667eea; text-decoration: none; font-size: 13px;">
                                        Ko'rish →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection