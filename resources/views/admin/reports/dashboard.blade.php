@extends('admin.layouts.app')

@section('content')
    @php
        // Same figures the controller already sends; this page only arranges them.
        $revenue = (float) $stats['total_revenue'];
        $paid = (float) $stats['total_paid'];
        $pending = (float) $stats['total_pending'];
        $paidShare = $revenue > 0 ? max(0, min(100, round($paid / $revenue * 100))) : 0;
        $methodMax = max(1, (float) $paymentMethods->max('total'));

        // One place for the colour of an order status.
        $statusTone = fn ($status) => match (strtolower((string) $status)) {
            'completed', 'delivered' => 'green',
            'in_progress' => 'blue',
            'cancelled' => 'red',
            'on_hold' => 'grey',
            default => 'amber',
        };
        $statusLabel = fn ($status) => ucfirst(str_replace('_', ' ', (string) ($status ?: 'pending')));
        $day = fn ($date) => $date ? \Carbon\Carbon::parse($date)->format('d M Y') : '-';
    @endphp

    <div class="container-fluid zeb-dash">

        {{-- Title and the three things people start most days with --}}
        <div class="zeb-dash-head">
            <div>
                <h4 class="fs-18 fw-semibold mb-1">Dashboard</h4>
                <div class="zeb-dash-date">{{ now()->format('l, d F Y') }}</div>
            </div>
            <div class="zeb-dash-actions">
                @can('manage-sewing-orders')
                    <a href="{{ route('sewing-orders.create') }}" class="btn btn-primary"><i class="mdi mdi-content-cut me-1"></i>New sewing order</a>
                @endcan
                @can('manage-orders')
                    <a href="{{ route('orders.create') }}" class="btn btn-secondary"><i class="mdi mdi-cart-outline me-1"></i>New order</a>
                @endcan
                @can('manage-measurements')
                    <a href="{{ route('measurements.create') }}" class="btn btn-secondary"><i class="mdi mdi-tape-measure me-1"></i>New measurement</a>
                @endcan
            </div>
        </div>

        {{-- Today --}}
        <div class="zeb-dash-title">Today</div>
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-gold h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Sewing orders</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-content-cut"></i></span>
                        </div>
                        <div class="zeb-stat-value">{{ $stats['today_sewing_orders'] }}</div>
                        <div class="zeb-stat-sub">{{ $stats['total_sewing_orders'] }} in total</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-blue h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Orders</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-cart-outline"></i></span>
                        </div>
                        <div class="zeb-stat-value">{{ $stats['today_orders'] }}</div>
                        <div class="zeb-stat-sub">Worth Rs {{ zeb_money($stats['today_revenue']) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-green h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Money received</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-cash-multiple"></i></span>
                        </div>
                        <div class="zeb-stat-value">Rs {{ zeb_money($stats['today_payments_received']) }}</div>
                        <div class="zeb-stat-sub">Order payments</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-red h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Expenses</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-trending-down"></i></span>
                        </div>
                        <div class="zeb-stat-value">Rs {{ zeb_money($stats['today_expenses']) }}</div>
                        <div class="zeb-stat-sub">Rs {{ zeb_money($stats['total_expenses']) }} in total</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Money so far: one card that shows how much of the revenue has come in --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-7">
                <div class="card zeb-money h-100">
                    <div class="card-body">
                        <div class="zeb-money-top">
                            <div>
                                <div class="zeb-stat-label">Order revenue</div>
                                <div class="zeb-money-big">Rs {{ zeb_money($revenue) }}</div>
                            </div>
                            <div class="zeb-money-share">{{ $paidShare }}% received</div>
                        </div>
                        <div class="zeb-bar" role="img" aria-label="{{ $paidShare }} percent of order revenue received">
                            <span style="width: {{ $paidShare }}%"></span>
                        </div>
                        <div class="zeb-money-split">
                            <div>
                                <span class="zeb-dot zeb-dot-green"></span>Received
                                <strong>Rs {{ zeb_money($paid) }}</strong>
                            </div>
                            <div>
                                <span class="zeb-dot zeb-dot-amber"></span>Still to come
                                <strong>Rs {{ zeb_money($pending) }}</strong>
                            </div>
                            <div>
                                <span class="zeb-dot zeb-dot-grey"></span>Orders paid in full
                                <strong>{{ $stats['completed_orders'] }} of {{ $stats['total_orders'] }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card h-100">
                    <div class="card-body zeb-glance">
                        <a href="{{ route('reports.pending-transactions') }}" class="zeb-glance-item">
                            <span class="zeb-stat-chip zeb-tone-amber"><i class="mdi mdi-clock-outline"></i></span>
                            <span><strong>{{ $stats['pending_orders'] }}</strong> orders not fully paid</span>
                        </a>
                        <a href="{{ route('reports.supplier-transactions') }}" class="zeb-glance-item">
                            <span class="zeb-stat-chip zeb-tone-gold"><i class="mdi mdi-truck-outline"></i></span>
                            <span><strong>Rs {{ zeb_money($stats['total_purchase_pending']) }}</strong> owed to suppliers · Rs {{ zeb_money($stats['total_purchase_paid']) }} paid</span>
                        </a>
                        <div class="zeb-glance-item">
                            <span class="zeb-stat-chip zeb-tone-blue"><i class="mdi mdi-account-group"></i></span>
                            <span><strong>{{ $stats['total_customers'] }}</strong> customers</span>
                        </div>
                        <div class="zeb-glance-item">
                            <span class="zeb-stat-chip zeb-tone-green"><i class="mdi mdi-package-variant"></i></span>
                            <span><strong>{{ $stats['total_products'] }}</strong> products
                                @if ($lowStockProducts->count() > 0)
                                    · <span class="text-danger">{{ $lowStockProducts->count() }} low on stock</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Work to do --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-7">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">Upcoming sewing deliveries</h5>
                        <a href="{{ route('sewing-orders.index') }}" class="zeb-link">All sewing orders</a>
                    </div>
                    <div class="card-body table-responsive">
                        @if ($nearestSewingOrders->count() > 0)
                            <table class="table table-hover table-sm align-middle zeb-table">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Customer</th>
                                        <th>Delivery</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($nearestSewingOrders as $order)
                                        <tr>
                                            <td><a href="{{ route('sewing-orders.show', $order->id) }}">{{ $order->sewing_order_number }}</a></td>
                                            <td>{{ $order?->customer?->name ?? 'Walk-in' }}
                                                <small class="zeb-muted d-block">{{ $order?->customer?->customer_id ?? '-' }}/{{ $order?->customer?->id ?? '-' }}</small>
                                            </td>
                                            <td class="text-nowrap">{{ $day($order->delivery_date) }}
                                                @if ($order->delivery_date->isToday())
                                                    <span class="zeb-pill zeb-pill-red">Today</span>
                                                @elseif($order->delivery_date->isTomorrow())
                                                    <span class="zeb-pill zeb-pill-amber">Tomorrow</span>
                                                @endif
                                            </td>
                                            <td><span class="zeb-pill zeb-pill-{{ $statusTone($order->order_status) }}">{{ $statusLabel($order->order_status) }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="zeb-empty"><i class="mdi mdi-calendar-check-outline"></i>No deliveries coming up.</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">Delivered, payment pending</h5>
                    </div>
                    <div class="card-body">
                        @forelse ($deliveredPendingOrders as $order)
                            @php
                                $orderPaid = $order->payments->where('type', 'payment')->sum('amount');
                                $orderLeft = max(0, $order->total_amount - $orderPaid);
                            @endphp
                            <a href="{{ route('sewing-orders.show', $order->id) }}" class="zeb-row">
                                <span class="zeb-row-main">
                                    <strong>{{ $order->customer->name ?? 'Walk-in' }}</strong>
                                    <small>{{ $order->sewing_order_number }} · {{ $day($order->delivery_date ?? $order->order_date) }}</small>
                                </span>
                                <span class="zeb-row-fig">
                                    <strong class="text-warning">Rs {{ zeb_money($orderLeft) }}</strong>
                                    <small>of Rs {{ zeb_money($order->total_amount) }}</small>
                                </span>
                            </a>
                        @empty
                            <div class="zeb-empty"><i class="mdi mdi-check-circle-outline"></i>Every delivered order is paid.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Today's lists --}}
        <div class="row g-3 mb-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">Today's sewing orders <span class="zeb-count">{{ count($todaySewingOrdersList) }}</span></h5>
                    </div>
                    <div class="card-body">
                        @forelse ($todaySewingOrdersList as $order)
                            <a href="{{ route('sewing-orders.show', $order->id) }}" class="zeb-row">
                                <span class="zeb-row-main">
                                    <strong>{{ $order?->customer?->name ?? 'Walk-in' }}</strong>
                                    <small>{{ $order->sewing_order_number }} · delivery {{ $day($order->delivery_date) }}</small>
                                </span>
                                <span class="zeb-pill zeb-pill-{{ $statusTone($order->order_status) }}">{{ $statusLabel($order->order_status) }}</span>
                            </a>
                        @empty
                            <div class="zeb-empty"><i class="mdi mdi-content-cut"></i>No sewing orders yet today.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">Today's orders <span class="zeb-count">{{ count($todayOrdersList) }}</span></h5>
                    </div>
                    <div class="card-body">
                        @forelse ($todayOrdersList as $order)
                            @php
                                $orderPaid = $order->payments->sum('amount');
                                $orderLeft = max(0, $order->total_amount - $orderPaid);
                            @endphp
                            <a href="{{ route('orders.show', $order->id) }}" class="zeb-row">
                                <span class="zeb-row-main">
                                    <strong>{{ $order->customer->name ?? 'Walk-in' }}</strong>
                                    <small>{{ $order->order_number }} · paid Rs {{ zeb_money($orderPaid) }}</small>
                                </span>
                                <span class="zeb-row-fig">
                                    <strong>Rs {{ zeb_money($order->total_amount) }}</strong>
                                    <small>
                                        @if ($orderLeft > 0)
                                            Rs {{ zeb_money($orderLeft) }} left
                                        @else
                                            Paid
                                        @endif
                                    </small>
                                </span>
                            </a>
                        @empty
                            <div class="zeb-empty"><i class="mdi mdi-cart-outline"></i>No orders yet today.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Low stock --}}
        @if ($lowStockProducts->count() > 0)
            <div class="card mb-4">
                <div class="card-header zeb-card-head">
                    <h5 class="mb-0"><i class="mdi mdi-alert-outline text-warning me-1"></i>Low on stock <span class="zeb-count">{{ $lowStockProducts->count() }}</span></h5>
                    <a href="{{ route('products.index') }}" class="zeb-link">All products</a>
                </div>
                <div class="card-body">
                    <div class="zeb-stock">
                        @foreach ($lowStockProducts as $product)
                            <div class="zeb-stock-item">
                                <strong>{{ $product->title }}</strong>
                                <small>{{ $product->brand->name ?? 'No brand' }} · {{ $product->category->name ?? 'No category' }}</small>
                                <span class="zeb-pill zeb-pill-red">{{ zeb_money($product->available_meters) }} m left</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- Recent activity --}}
        <div class="row g-3 mb-4">
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">Recent orders</h5>
                        <a href="{{ route('orders.index') }}" class="zeb-link">All orders</a>
                    </div>
                    <div class="card-body">
                        @forelse ($recentOrders as $order)
                            @php $orderLeft = $order->total_amount - $order->payments->sum('amount'); @endphp
                            <a href="{{ route('orders.show', $order->id) }}" class="zeb-row">
                                <span class="zeb-row-main">
                                    <strong>{{ $order?->customer?->name ?? 'Walk-in' }}</strong>
                                    <small>{{ $order->order_number }} · {{ $day($order->order_date) }} · {{ $order?->customer?->customer_id ?? '-' }}/{{ $order?->customer?->id ?? '-' }}</small>
                                </span>
                                <span class="zeb-row-fig">
                                    <strong>Rs {{ zeb_money($order->total_amount) }}</strong>
                                    <span class="zeb-pill zeb-pill-{{ $orderLeft <= 0 ? 'green' : 'amber' }}">{{ $orderLeft <= 0 ? 'Paid' : 'Pending' }}</span>
                                </span>
                            </a>
                        @empty
                            <div class="zeb-empty"><i class="mdi mdi-cart-outline"></i>No orders yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">Recent payments</h5>
                        <a href="{{ route('reports.transactions') }}" class="zeb-link">All transactions</a>
                    </div>
                    <div class="card-body">
                        @forelse ($recentPayments as $payment)
                            @php
                                [$kind, $tone] = match ($payment->payable_type) {
                                    'App\Models\Order' => ['Order', 'green'],
                                    'App\Models\SewingOrder' => ['Sewing order', 'gold'],
                                    'App\Models\User' => ['Worker payment', 'amber'],
                                    default => ['Purchase', 'blue'],
                                };
                            @endphp
                            <div class="zeb-row">
                                <span class="zeb-row-main">
                                    <strong><span class="zeb-pill zeb-pill-{{ $tone }}">{{ $kind }}</span></strong>
                                    <small>{{ $payment->payment_date->format('d M Y, H:i') }} · {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</small>
                                </span>
                                <span class="zeb-row-fig"><strong>Rs {{ zeb_money($payment->amount) }}</strong></span>
                            </div>
                        @empty
                            <div class="zeb-empty"><i class="mdi mdi-cash-multiple"></i>No payments yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-xl-5">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">How money came in and went out</h5>
                    </div>
                    <div class="card-body">
                        @forelse ($paymentMethods as $method)
                            <div class="zeb-method">
                                <div class="zeb-method-top">
                                    <span>{{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}</span>
                                    <strong>Rs {{ zeb_money($method->total) }}</strong>
                                </div>
                                <div class="zeb-bar zeb-bar-thin"><span style="width: {{ max(2, round($method->total / $methodMax * 100)) }}%"></span></div>
                            </div>
                        @empty
                            <div class="zeb-empty"><i class="mdi mdi-cash-multiple"></i>No payments recorded yet.</div>
                        @endforelse
                        <div class="zeb-quick">
                            <a href="{{ route('reports.pending-transactions') }}">Pending</a>
                            <a href="{{ route('reports.completed-transactions') }}">Completed</a>
                            <a href="{{ route('reports.customer-transactions') }}">By customer</a>
                            <a href="{{ route('reports.supplier-transactions') }}">By supplier</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-7">
                <div class="card h-100">
                    <div class="card-header zeb-card-head">
                        <h5 class="mb-0">Recent expenses</h5>
                        <a href="{{ route('expenses.index') }}" class="zeb-link">All expenses</a>
                    </div>
                    <div class="card-body">
                        @forelse ($recentExpenses as $expense)
                            <div class="zeb-row">
                                <span class="zeb-row-main">
                                    <strong>{{ $expense->title }}</strong>
                                    <small>{{ $day($expense->date) }} · {{ $expense->category ? ucfirst(str_replace('_', ' ', $expense->category)) : 'No category' }} · by {{ $expense?->user?->name ?? 'Unknown' }}</small>
                                </span>
                                <span class="zeb-row-fig"><strong class="text-danger">Rs {{ zeb_money($expense->amount) }}</strong></span>
                            </div>
                        @empty
                            <div class="zeb-empty"><i class="mdi mdi-trending-down"></i>No expenses yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
