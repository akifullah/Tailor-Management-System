@extends('admin.layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="py-3">
            <h4 class="fs-18 fw-semibold mb-0">Inventory Dashboard</h4>
        </div>



        <!-- Stats Cards -->
        <div class="row g-3 align-items-stretch mb-4">
            <div class="col-6 col-md-4 col-xl">
                <div class="card zeb-stat zeb-tone-gold h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Total products</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-package-variant"></i></span>
                        </div>
                        <div class="zeb-stat-value">{{ $stats['total_products'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card zeb-stat zeb-tone-blue h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Total customers</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-account-group"></i></span>
                        </div>
                        <div class="zeb-stat-value">{{ $stats['total_customers'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card zeb-stat zeb-tone-green h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Today's orders</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-cart-outline"></i></span>
                        </div>
                        <div class="zeb-stat-value">{{ $stats['today_orders'] }}</div>
                        <div class="zeb-stat-sub">Revenue: Rs {{ number_format($stats['today_revenue'], 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-xl">
                <div class="card zeb-stat zeb-tone-amber h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Total revenue</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-cash-multiple"></i></span>
                        </div>
                        <div class="zeb-stat-value">Rs {{ number_format($stats['total_revenue'], 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 col-xl">
                <div class="card zeb-stat zeb-tone-red h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Total expenses</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-trending-down"></i></span>
                        </div>
                        <div class="zeb-stat-value">Rs {{ number_format($stats['total_expenses'], 2) }}</div>
                        <div class="zeb-stat-sub">Today: Rs {{ number_format($stats['today_expenses'], 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section -->
        <div class="row align-items-stretch mb-3">


            <!-- Transaction Statistics -->
            <div class="row g-3 align-items-stretch mb-3">
                <div class="col-md-12">
                    <h5 class="mb-0">Transaction Overview</h5>
                </div>
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-green h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Total paid (orders)</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-check-circle-outline"></i></span>
                        </div>
                        <div class="zeb-stat-value">Rs {{ number_format($stats['total_paid'], 2) }}</div>
                        <div class="zeb-stat-sub">Today: Rs {{ number_format($stats['today_payments_received'], 2) }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-amber h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Pending amount</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-clock-outline"></i></span>
                        </div>
                        <div class="zeb-stat-value">Rs {{ number_format($stats['total_pending'], 2) }}</div>
                        <div class="zeb-stat-sub">{{ $stats['pending_orders'] }} pending orders</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-blue h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Completed orders</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-cart-outline"></i></span>
                        </div>
                        <div class="zeb-stat-value">{{ $stats['completed_orders'] }}</div>
                        <div class="zeb-stat-sub">Out of {{ $stats['total_orders'] }} total</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="card zeb-stat zeb-tone-gold h-100">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Purchase payments</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-truck-outline"></i></span>
                        </div>
                        <div class="zeb-stat-value">Rs {{ number_format($stats['total_purchase_paid'], 2) }}</div>
                        <div class="zeb-stat-sub">Pending: Rs {{ number_format($stats['total_purchase_pending'], 2) }}</div>
                    </div>
                </div>
            </div>
            </div>
            <div class="row">
                <div class="col-lg-6 mb-3">
                    <!-- Today's Sewing Orders -->
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Today's Sewing Orders ({{ count($todaySewingOrdersList) }})</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover table-sm table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Delivery Date</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($todaySewingOrdersList as $order)
                                        <tr>
                                            <td><a
                                                    href="{{ route('sewing-orders.show', $order->id) }}">{{ $order->sewing_order_number }}</a>
                                            </td>
                                            <td>{{ $order?->customer?->name ?? 'Walk-in' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($order->delivery_date)->format('Y-m-d') }}</td>
                                            <td>{{ ucfirst($order->order_status ?? 'pending') }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('sewing-orders.show', $order->id) }}"
                                                    class="btn btn-sm btn-outline-primary">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No sewing orders today.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <div class="col-lg-6 mb-3">
                    <!-- Today's Orders -->
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Today's Orders ({{ count($todayOrdersList) }})</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover table-sm table-striped align-middle">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        {{-- <th>Date</th> --}}
                                        <th>Total</th>
                                        <th>Paid</th>
                                        <th>Remaining</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($todayOrdersList as $order)
                                        @php
                                            $paid = $order->payments->sum('amount');
                                            $pending = max(0, $order->total_amount - $paid);
                                        @endphp
                                        <tr>
                                            <td><a
                                                    href="{{ route('orders.show', $order->id) }}">{{ $order->order_number }}</a>
                                            </td>
                                            <td>{{ $order->customer->name ?? 'Walk-in' }}</td>
                                            {{-- <td>{{ \Carbon\Carbon::parse($order->order_date)->format('Y-m-d') }}</td> --}}
                                            <td>Rs {{ number_format($order->total_amount, 2) }}</td>
                                            <td>Rs {{ number_format($paid, 2) }}</td>
                                            <td>Rs {{ number_format($pending, 2) }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                    class="btn btn-sm btn-outline-primary">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No orders today.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


            </div>




            <!-- Delivered Sewing Orders With Pending Payment -->
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Delivered Sewing Orders (Payment Pending)</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-hover table-sm table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Delivered On</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Remaining</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($deliveredPendingOrders as $order)
                                @php
                                    $paid = $order->payments->where('type', 'payment')->sum('amount');
                                    $pending = max(0, $order->total_amount - $paid);
                                @endphp
                                <tr>
                                    <td><a
                                            href="{{ route('sewing-orders.show', $order->id) }}">{{ $order->sewing_order_number }}</a>
                                    </td>
                                    <td>{{ $order->customer->name ?? 'Walk-in' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($order->delivery_date ?? $order->order_date)->format('Y-m-d') }}
                                    </td>
                                    <td class="text-capitalize">{{ $order->order_status }}</td>
                                    <td>Rs {{ number_format($order->total_amount, 2) }}</td>
                                    <td>Rs {{ number_format($paid, 2) }}</td>
                                    <td>Rs {{ number_format($pending, 2) }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('sewing-orders.show', $order->id) }}"
                                            class="btn btn-sm btn-outline-primary">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No delivered orders with pending
                                        payments.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card zeb-stat zeb-tone-gold">
                    <div class="card-body">
                        <div class="zeb-stat-head">
                            <span class="zeb-stat-label">Total sewing orders</span>
                            <span class="zeb-stat-chip"><i class="mdi mdi-content-cut"></i></span>
                        </div>
                        <div class="zeb-stat-value">{{ $stats['total_sewing_orders'] }}</div>
                        <div class="zeb-stat-sub">Today: {{ $stats['today_sewing_orders'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-9 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="mb-0">Upcoming Sewing Deliveries</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped table-sm">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Customer</th>
                                        <th>Delivery Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($nearestSewingOrders as $order)
                                        <tr>
                                            <td>
                                                <a href="{{ route('sewing-orders.show', $order->id) }}">{{ $order->sewing_order_number }}</a></td>
                                            <td>{{ $order?->customer?->name }}<br><small class="text-muted">{{ $order?->customer?->customer_id ?? "-" }}/{{ $order?->customer?->id ?? "-" }}</small></td>
                                            <td>
                                                {{ $order->delivery_date->format('Y-m-d') }}
                                                @if ($order->delivery_date->isToday())
                                                    <span class="badge bg-danger">Today</span>
                                                @elseif($order->delivery_date->isTomorrow())
                                                    <span class="badge bg-warning">Tomorrow</span>
                                                @endif
                                            </td>
                                            <td>{{ ucfirst($order->order_status) }}</td>
                                            <td>
                                                <a href="{{ route('sewing-orders.show', $order->id) }}"
                                                    class="btn btn-sm btn-primary">View</a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No upcoming deliveries</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Payment Method Breakdown -->
            @if ($paymentMethods->count() > 0)
                <div class="row align-items-stretch mb-3">
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Payment Methods Breakdown</h5>
                            </div>
                            <div class="card-body">
                                <table class="table table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Payment Method</th>
                                            <th class="text-end">Total Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($paymentMethods as $method)
                                            <tr>
                                                <td>{{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}</td>
                                                <td class="text-end"><strong>Rs
                                                        {{ number_format($method->total, 2) }}</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Quick Links</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <a href="{{ route('reports.transactions') }}" class="btn btn-outline-primary">All
                                        Transactions</a>
                                    <a href="{{ route('reports.pending-transactions') }}"
                                        class="btn btn-outline-warning">Pending Transactions</a>
                                    <a href="{{ route('reports.completed-transactions') }}"
                                        class="btn btn-outline-success">Completed Transactions</a>
                                    <a href="{{ route('reports.customer-transactions') }}"
                                        class="btn btn-outline-info">Customer Transactions</a>
                                    <a href="{{ route('reports.supplier-transactions') }}"
                                        class="btn btn-outline-secondary">Supplier Transactions</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Low Stock Alert -->
            @if ($lowStockProducts->count() > 0)
                <div class="row align-items-stretch mb-3">
                    <div class="col-12">
                        <div class="card border-warning h-100">
                            <div class="card-header bg-warning-subtle">
                                <h5 class="mb-0"><i class="mdi mdi-alert-outline text-warning me-1"></i>Low Stock Products</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Brand</th>
                                                <th>Category</th>
                                                <th>Available Meters</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($lowStockProducts as $product)
                                                <tr>
                                                    <td>{{ $product->title }}</td>
                                                    <td>{{ $product->brand->name ?? 'N/A' }}</td>
                                                    <td>{{ $product->category->name ?? 'N/A' }}</td>
                                                    <td>{{ $product->available_meters }}</td>
                                                    <td><span class="badge bg-danger">Low Stock</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Recent Transactions -->
            <div class="row align-items-stretch mb-3">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Transactions</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th>Amount</th>
                                            <th>Method</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentPayments as $payment)
                                            <tr>
                                                <td>{{ $payment->payment_date->format('Y-m-d H:i') }}</td>
                                                <td>
                                                    @if ($payment->payable_type === 'App\Models\Order')
                                                    <span class="badge bg-success">Order</span>
                                                    @elseif($payment->payable_type === 'App\Models\SewingOrder')
                                                        <span class="badge bg-primary">Sewing Payment</span>
                                                    @elseif($payment->payable_type === 'App\Models\User')
                                                        <span class="badge bg-warning">Worker Payment</span>
                                                    @else
                                                        <span class="badge bg-info">Purchase</span>
                                                    @endif
                                                </td>
                                                <td><strong>Rs {{ number_format($payment->amount, 2) }}</strong></td>
                                                <td><span
                                                        class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No recent transactions
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Orders</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Order #</th>
                                            <th>Customer</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($recentOrders->count() > 0)
                                            @foreach ($recentOrders as $order)
                                                @php
                                                    $totalPaid = $order->payments->sum('amount');
                                                    $remaining = $order->total_amount - $totalPaid;
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('orders.show', $order->id) }}">{{ $order->order_number }}</a>
                                                    </td>
                                                    <td>{{ $order?->customer?->name }}<br><small class="text-muted">{{ $order?->customer?->customer_id ?? "-" }}/{{ $order?->customer?->id ?? "-" }}</small></td>
                                                    <td>{{ $order->order_date->format("Y-m-d") }}</td>
                                                    <td>Rs {{ number_format($order->total_amount, 2) }}</td>
                                                    <td>
                                                        @if ($remaining <= 0)
                                                            <span class="badge bg-success">Paid</span>
                                                        @else
                                                            <span class="badge bg-warning">Pending</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No recent orders</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Expenses -->
            <div class="row align-items-stretch mb-3">
                <div class="col-12">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0">Recent Expenses</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Amount</th>
                                            <th>Added By</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentExpenses as $expense)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($expense->date)->format('Y-m-d') }}</td>
                                                <td>{{ $expense->title }}</td>
                                                <td>{{ $expense->category ?? '-' }}</td>
                                                <td><strong>Rs {{ number_format($expense->amount, 2) }}</strong></td>
                                                <td>{{ $expense?->user?->name ?? 'Unknown' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No recent expenses</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
