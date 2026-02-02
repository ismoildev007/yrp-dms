@extends('layouts.dashboard')

@section('title', $customer->name)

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

        .customer-info {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item label {
            display: block;
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .info-item value {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .debt-amount {
            font-size: 32px;
            font-weight: 700;
            color: #dc2626;
        }

        .debt-amount.zero {
            color: #059669;
        }

        .calculator-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .calculator-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #111827;
        }

        .calculator-buttons {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .calc-btn {
            padding: 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            background: white;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: 600;
        }

        .calc-btn:hover {
            border-color: #667eea;
            background: #f9fafb;
        }

        .calc-btn.active {
            border-color: #667eea;
            background: #ede9fe;
            color: #667eea;
        }

        .form-group {
            margin-bottom: 16px;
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
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }

        .preview-box {
            background: #f9fafb;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .preview-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .preview-row:last-child {
            margin-bottom: 0;
            padding-top: 8px;
            border-top: 2px solid #e5e7eb;
            font-weight: 600;
            font-size: 16px;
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
            width: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .btn-success {
            background: #059669;
            color: white;
        }

        .history-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .history-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
            color: #111827;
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
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            border-bottom: 2px solid #e5e7eb;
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

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #6b7280;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 16px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .page-title {
                font-size: 22px;
            }

            .customer-info,
            .calculator-card,
            .history-card {
                padding: 16px;
                margin-bottom: 16px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .debt-amount {
                font-size: 24px;
            }

            .calculator-buttons {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .calc-btn {
                padding: 14px;
                font-size: 15px;
            }

            .form-control {
                font-size: 16px;
                /* Prevents zoom on iOS */
                padding: 14px;
            }

            .btn {
                padding: 14px 20px;
                font-size: 16px;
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
            .page-title {
                font-size: 20px;
            }

            .breadcrumb {
                font-size: 13px;
            }

            .calculator-title,
            .history-title {
                font-size: 16px;
            }
        }
    </style>

    <div class="page-header">
        <h1 class="page-title">{{ $customer->name }}</h1>
        <div class="breadcrumb">
            <a href="{{ route('customers.index') }}">Mijozlar</a> / {{ $customer->name }}
        </div>
    </div>

    <div class="customer-info">
        <div class="info-grid">
            <div class="info-item">
                <label>Telefon raqam</label>
                <value>{{ $customer->phone }}</value>
            </div>
            <div class="info-item">
                <label>Yaratilgan</label>
                <value>{{ $customer->created_at->format('d.m.Y H:i') }}</value>
            </div>
            <div class="info-item">
                <label>Joriy qarz</label>
                <value class="debt-amount {{ $customer->hasDebt() ? '' : 'zero' }}">
                    {{ $customer->formatted_debt }}
                </value>
            </div>
        </div>
    </div>

    <div class="calculator-card">
        <h2 class="calculator-title">🧮 Qarz boshqaruvi</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="calculator-buttons">
            <button type="button" class="calc-btn" onclick="setMode('add')">
                ➕ Qarz qo'shish
            </button>
            <button type="button" class="calc-btn" onclick="setMode('payment')">
                💰 To'lov qabul qilish
            </button>
            <button type="button" class="calc-btn" onclick="setMode('set')">
                🔢 Qarzni o'zgartirish
            </button>
        </div>

        <form id="debtForm" method="POST" action="">
            @csrf
            <div id="addMode" style="display: none;">
                <div class="form-group">
                    <label class="form-label">Qarz summasini kiriting</label>
                    <input type="number" id="addAmountInput" name="amount" class="form-control" placeholder="0" step="0.01"
                        min="0.01">
                </div>

                <div id="addPreview" class="preview-box" style="display: none;">
                    <div class="preview-row">
                        <span>Hozirgi qarz:</span>
                        <span id="addCurrentDebt">{{ number_format($customer->current_debt, 0, '.', ' ') }} so'm</span>
                    </div>
                    <div class="preview-row">
                        <span>Qo'shiladigan summa:</span>
                        <span id="addAmount" style="color: #dc2626; font-weight: 600;">+0 so'm</span>
                    </div>
                    <div class="preview-row" style="border-top: 2px solid #e5e7eb; padding-top: 8px; margin-top: 8px;">
                        <span style="font-weight: 600;">Yangi qarz:</span>
                        <span id="addNewDebt"
                            style="font-weight: 700; color: #dc2626; font-size: 16px;">{{ number_format($customer->current_debt, 0, '.', ' ') }}
                            so'm</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Izoh (ixtiyoriy)</label>
                    <input type="text" name="description" class="form-control" placeholder="Masalan: Mahsulot sotib oldi">
                </div>
                <button type="submit" class="btn btn-danger">Qarz qo'shish</button>
            </div>

            <div id="paymentMode" style="display: none;">
                <div class="form-group">
                    <label class="form-label">To'lov summasini kiriting</label>
                    <input type="number" name="amount" class="form-control" placeholder="0" step="0.01" min="0.01"
                        max="{{ $customer->current_debt }}">
                    <div style="font-size: 13px; color: #6b7280; margin-top: 4px;">
                        Maksimal: {{ $customer->formatted_debt }}
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Izoh (ixtiyoriy)</label>
                    <input type="text" name="description" class="form-control" placeholder="Masalan: Naqd to'lov">
                </div>
                <button type="submit" class="btn btn-success">To'lovni qabul qilish</button>
            </div>

            <div id="setMode" style="display: none;">
                <div class="form-group">
                    <label class="form-label">Kalkulyator</label>
                    <input type="text" id="calcExpression" name="expression" class="form-control"
                        placeholder="+500, -200, =1000">
                    <div style="font-size: 13px; color: #6b7280; margin-top: 4px;">
                        <strong>+500</strong> - qarz qo'shish | <strong>-200</strong> - to'lov | <strong>=1000</strong> -
                        qarzni o'zgartirish
                    </div>
                </div>
                <div id="calcPreview" class="preview-box" style="display: none;">
                    <div class="preview-row">
                        <span>Hozirgi qarz:</span>
                        <span id="currentDebt">{{ number_format($customer->current_debt, 0, '.', ' ') }} so'm</span>
                    </div>
                    <div class="preview-row">
                        <span>O'zgarish:</span>
                        <span id="changeAmount">0 so'm</span>
                    </div>
                    <div class="preview-row">
                        <span>Yangi qarz:</span>
                        <span id="newDebt">{{ number_format($customer->current_debt, 0, '.', ' ') }} so'm</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Izoh (ixtiyoriy)</label>
                    <input type="text" name="description" class="form-control" placeholder="Avtomatik tavsif qo'shiladi">
                </div>
                <button type="submit" class="btn btn-primary">Qarzni yangilash</button>
            </div>
        </form>
    </div>

    <div class="history-card">
        <h2 class="history-title">📊 Tarix</h2>

        @if($history->isEmpty())
            <div class="empty-state">
                <p>Hali tarix yo'q</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sana</th>
                            <th>Amal</th>
                            <th>Avvalgi</th>
                            <th>Yangi</th>
                            <th>O'zgarish</th>
                            <th>Izoh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $item)
                            <tr>
                                <td>{{ $item->created_at->format('d.m.Y H:i') }}</td>
                                <td>
                                    <span class="badge"
                                        style="background: {{ $item->action_type->color() == 'success' ? '#d1fae5' : '#fee2e2' }}; color: {{ $item->action_type->color() == 'success' ? '#065f46' : '#991b1b' }};">
                                        {{ $item->action_type->label() }}
                                    </span>
                                </td>
                                <td>{{ number_format($item->previous_amount, 0, '.', ' ') }} so'm</td>
                                <td>{{ number_format($item->new_amount, 0, '.', ' ') }} so'm</td>
                                <td>{{ $item->formatted_change }}</td>
                                <td>{{ $item->description ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($history->hasPages())
                <div style="padding: 20px 0;">
                    {{ $history->links() }}
                </div>
            @endif
        @endif
    </div>

    @push('scripts')
        <script>
            let currentMode = null;
            const customerId = {{ $customer->id }};

            function setMode(mode) {
                currentMode = mode;

                // Hide all modes
                document.getElementById('addMode').style.display = 'none';
                document.getElementById('paymentMode').style.display = 'none';
                document.getElementById('setMode').style.display = 'none';

                // Remove active class from all buttons
                document.querySelectorAll('.calc-btn').forEach(btn => btn.classList.remove('active'));

                // Show selected mode
                if (mode === 'add') {
                    document.getElementById('addMode').style.display = 'block';
                    document.getElementById('debtForm').action = `/customers/${customerId}/debt/add`;
                    event.target.classList.add('active');
                } else if (mode === 'payment') {
                    document.getElementById('paymentMode').style.display = 'block';
                    document.getElementById('debtForm').action = `/customers/${customerId}/debt/payment`;
                    event.target.classList.add('active');
                } else if (mode === 'set') {
                    document.getElementById('setMode').style.display = 'block';
                    document.getElementById('debtForm').action = `/customers/${customerId}/debt/update`;
                    event.target.classList.add('active');
                }
            }

            // Calculator preview for debt addition
            const addAmountInput = document.getElementById('addAmountInput');
            if (addAmountInput) {
                addAmountInput.addEventListener('input', function () {
                    const amount = parseFloat(this.value) || 0;
                    const currentDebt = {{ $customer->current_debt }};

                    if (amount > 0) {
                        document.getElementById('addPreview').style.display = 'block';
                        document.getElementById('addAmount').textContent =
                            '+' + amount.toLocaleString('uz-UZ') + ' so\'m';
                        document.getElementById('addNewDebt').textContent =
                            (currentDebt + amount).toLocaleString('uz-UZ') + ' so\'m';
                    } else {
                        document.getElementById('addPreview').style.display = 'none';
                    }
                });
            }

            // Calculator preview for set mode
            const calcInput = document.getElementById('calcExpression');
            if (calcInput) {
                calcInput.addEventListener('input', async function () {
                    const expression = this.value.trim();
                    if (!expression) {
                        document.getElementById('calcPreview').style.display = 'none';
                        return;
                    }

                    try {
                        const response = await fetch(`/customers/${customerId}/debt/calculate-preview`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ expression })
                        });

                        const data = await response.json();

                        document.getElementById('calcPreview').style.display = 'block';
                        document.getElementById('changeAmount').textContent =
                            (data.result - {{ $customer->current_debt }}).toLocaleString('uz-UZ') + ' so\'m';
                        document.getElementById('newDebt').textContent =
                            data.result.toLocaleString('uz-UZ') + ' so\'m';
                    } catch (error) {
                        console.error('Calculator error:', error);
                    }
                });
            }

            // Form submit handler - disable hidden inputs to prevent validation errors
            document.getElementById('debtForm').addEventListener('submit', function (e) {
                // Disable all inputs in hidden modes
                const modes = ['addMode', 'paymentMode', 'setMode'];
                modes.forEach(modeId => {
                    const modeDiv = document.getElementById(modeId);
                    if (modeDiv.style.display === 'none') {
                        // Disable all inputs in this hidden mode
                        modeDiv.querySelectorAll('input, textarea, select').forEach(input => {
                            input.disabled = true;
                        });
                    }
                });
            });
        </script>
    @endpush
@endsection