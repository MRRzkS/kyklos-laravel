<aside class="w-60 shrink-0 border-r border-slate-800 bg-slate-900 p-4">
    <div class="mb-6 px-3">
        <p class="text-lg font-semibold text-white">Kyklos</p>
        <p class="text-xs text-slate-500">Purchase &amp; Sales Cycle</p>
    </div>

    <nav class="space-y-5">
        <div class="space-y-1">
            @include('partials.nav-link', [
                'url' => route('dashboard'),
                'pattern' => 'dashboard',
                'label' => 'Dashboard',
            ])
        </div>

        @canany(['item.view', 'vendor.view', 'customer.view'])
            <div>
                <p class="nav-group-title">Master Data</p>
                <div class="space-y-1">
                    @can('item.view')
                        @include('partials.nav-link', ['url' => route('items.index'), 'pattern' => 'items.*', 'label' => 'Barang'])
                    @endcan
                    @can('vendor.view')
                        @include('partials.nav-link', ['url' => route('vendors.index'), 'pattern' => 'vendors.*', 'label' => 'Vendor'])
                    @endcan
                    @can('customer.view')
                        @include('partials.nav-link', ['url' => route('customers.index'), 'pattern' => 'customers.*', 'label' => 'Pelanggan'])
                    @endcan
                </div>
            </div>
        @endcanany

        @can('purchase-order.view')
            <div>
                <p class="nav-group-title">Siklus Pembelian</p>
                <div class="space-y-1">
                    @include('partials.nav-link', ['url' => route('purchase-orders.index'), 'pattern' => 'purchase-orders.*', 'label' => 'Purchase Order'])
                </div>
            </div>
        @endcan

        @canany(['sales-order.view', 'payment.view'])
            <div>
                <p class="nav-group-title">Siklus Penjualan</p>
                <div class="space-y-1">
                    @can('sales-order.view')
                        @include('partials.nav-link', ['url' => route('sales-orders.index'), 'pattern' => 'sales-orders.*', 'label' => 'Sales Order'])
                    @endcan
                    @can('payment.view')
                        @include('partials.nav-link', ['url' => route('payments.index'), 'pattern' => 'payments.*', 'label' => 'Pembayaran'])
                    @endcan
                </div>
            </div>
        @endcanany

        @canany(['user.view', 'role.view'])
            <div>
                <p class="nav-group-title">Pengaturan</p>
                <div class="space-y-1">
                    @can('user.view')
                        @include('partials.nav-link', ['url' => route('users.index'), 'pattern' => 'users.*', 'label' => 'Pengguna'])
                    @endcan
                    @can('role.view')
                        @include('partials.nav-link', ['url' => route('roles.index'), 'pattern' => 'roles.*', 'label' => 'Peran &amp; Hak Akses'])
                    @endcan
                </div>
            </div>
        @endcanany
    </nav>
</aside>
