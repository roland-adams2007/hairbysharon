@extends('layouts.admin')

@section('title', 'Orders')

@section('heading', 'Orders')

@section('admin-content')
    @php
        // Demo data. Delete this block once the controller passes real orders.
        $names = ['Amaka Obi', 'Tolu Adeyemi', 'Zainab Bello', 'Chioma Eze', 'Funke Balogun', 'Ngozi Nwosu',
            'Halima Musa', 'Ifeoma Okafor', 'Bisi Ogunleye', 'Kemi Lawal', 'Aisha Sani'];
        $states = [
            ['pending', 'unfulfilled'], ['paid', 'unfulfilled'], ['paid', 'processing'], ['paid', 'shipped'],
            ['paid', 'delivered'], ['failed', 'unfulfilled'], ['refunded', 'cancelled'],
        ];
        $orders = collect(range(0, 83))->map(function (int $i) use ($names, $states) {
            [$payment, $fulfilment] = $states[$i % count($states)];

            return (object) [
                'id' => 1084 - $i,
                'customer_name' => $names[$i % count($names)],
                'payment_status' => $payment,
                'fulfilment_status' => $fulfilment,
                'courier' => in_array($fulfilment, ['shipped', 'delivered']) ? 'GIG Logistics' : null,
                'tracking_number' => in_array($fulfilment, ['shipped', 'delivered']) ? 'DEMO-' . (1084 - $i) : null,
                'total' => 45000 + (($i * 17500) % 180000),
                'created_at' => \Illuminate\Support\Carbon::parse('2026-12-27 21:00', 'Africa/Lagos')->subHours($i * 7),
            ];
        });

        $paymentStyles = [
            'paid' => 'bg-emerald-50 text-emerald-700',
            'pending' => 'bg-amber-50 text-amber-700',
            'failed' => 'bg-red-50 text-red-700',
            'refunded' => 'bg-stone-100 text-stone-700',
        ];

        $fulfilmentStyles = [
            'unfulfilled' => 'bg-amber-50 text-amber-700',
            'processing' => 'bg-sky-50 text-sky-700',
            'shipped' => 'bg-violet-50 text-violet-700',
            'delivered' => 'bg-emerald-50 text-emerald-700',
            'cancelled' => 'bg-red-50 text-red-700',
        ];

        $cards = [
            ['total', 'Total Orders', 'All orders', 'shopping-bag'],
            ['revenue', 'Revenue', 'From paid orders', 'wallet'],
            ['open', 'To Fulfil', 'Paid, not yet shipped', 'package'],
            ['unpaid', 'Pending Payment', 'Awaiting payment', 'clock'],
        ];

        $badge = 'inline-block rounded-full px-2.5 py-0.5 text-xs font-medium capitalize';
        $field = 'rounded-lg border border-stone-200 bg-white px-3 py-2 outline-none focus:border-[#4a1834]';
        $button = 'cursor-pointer rounded-lg border border-stone-200 px-3 py-1.5 font-medium transition hover:bg-stone-50 disabled:cursor-not-allowed disabled:opacity-40';
    @endphp

    {{-- gap-px over a grey background draws the inner dividers --}}
    <div class="grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-stone-200 bg-stone-200 lg:grid-cols-4">
        @foreach ($cards as [$key, $label, $hint, $icon])
            <div class="min-w-0 bg-white p-5">
                <div class="flex items-start justify-between gap-2 text-stone-500">
                    <p class="text-base">{{ $label }}</p>
                    <x-dynamic-component :component="'lucide-' . $icon" class="size-4 shrink-0" aria-hidden="true" />
                </div>
                <p data-stat="{{ $key }}" class="mt-3 truncate text-2xl font-semibold tabular-nums">0</p>
                <p class="mt-1 text-stone-500">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    <section class="min-w-0 overflow-hidden rounded-xl border border-stone-200">
        <div class="flex flex-wrap gap-2 p-4">
            <input type="search" id="search" placeholder="Search name or order number" aria-label="Search orders"
                autocomplete="off" class="{{ $field }} w-full min-w-0 sm:w-auto sm:flex-1">

            <select id="payment-filter" aria-label="Filter by payment" class="{{ $field }} flex-1 sm:flex-none">
                <option value="">All payments</option>
                @foreach (array_keys($paymentStyles) as $option)
                    <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                @endforeach
            </select>

            <select id="fulfilment-filter" aria-label="Filter by fulfilment" class="{{ $field }} flex-1 sm:flex-none">
                <option value="">All fulfilment</option>
                @foreach (array_keys($fulfilmentStyles) as $option)
                    <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                @endforeach
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left">
                <thead class="border-y border-stone-200 bg-stone-50 text-stone-500">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">Order</th>
                        <th scope="col" class="px-4 py-3 font-medium">Customer</th>
                        <th scope="col" class="px-4 py-3 font-medium">Date</th>
                        <th scope="col" class="px-4 py-3 font-medium">Payment</th>
                        <th scope="col" class="px-4 py-3 font-medium">Fulfilment</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Total</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($orders as $order)
                        <tr data-id="{{ $order->id }}" class="hover:bg-stone-50">
                            <td class="px-4 py-3">
                                <p class="font-semibold">#{{ $order->id }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $order->customer_name }}</td>
                            <td class="px-4 py-3 text-stone-500">
                                <p>{{ $order->created_at->format('j M Y') }}</p>
                                <p class="text-xs">{{ $order->created_at->format('h:i a') }}</p>
                            </td>
                            <td class="px-4 py-3"><span data-payment></span></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                <select data-fulfilment aria-label="Fulfilment status of order #{{ $order->id }}">
                                    @foreach (array_keys($fulfilmentStyles) as $option)
                                        <option value="{{ $option }}" class="bg-white text-stone-900">{{ ucfirst($option) }}</option>
                                    @endforeach
                                </select>
                                <button type="button" data-save hidden
                                    class="cursor-pointer rounded-lg bg-[#4a1834] px-3 py-1 text-xs font-medium text-white hover:bg-[#35101f]">
                                    Save
                                </button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right tabular-nums">₦{{ number_format($order->total, 2) }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ url('admin/orders/' . $order->id) }}"
                                        class="{{ $button }} inline-flex items-center gap-1.5">
                                        <x-lucide-eye class="size-4" aria-hidden="true" />
                                        Manage
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p id="empty" hidden class="py-12 text-center text-stone-500">No orders match.</p>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-stone-200 px-4 py-3">
            <p id="summary" class="text-stone-500" aria-live="polite"></p>
            <nav id="pagination" class="flex flex-wrap items-center gap-1" aria-label="Pagination"></nav>
        </div>
    </section>

    <p id="notice" role="status" class="min-h-5 text-stone-600"></p>

@endsection

@push('scripts')
    <script>
        (() => {
            const PER_PAGE = 10;
            const orders = new Map(@json($orders->values()).map((order) => [String(order.id), order]));
            const styles = {
                payment: @json($paymentStyles),
                fulfilment: @json($fulfilmentStyles),
            };
            const badge = @json($badge);

            const byId = (id) => document.getElementById(id);
            const rows = [...document.querySelectorAll('tr[data-id]')];
            const search = byId('search');
            const paymentFilter = byId('payment-filter');
            const fulfilmentFilter = byId('fulfilment-filter');
            // Selected in the dropdown but not saved yet, keyed by order id.
            const drafts = new Map();
            const money = (value) => '₦' + Number(value).toLocaleString('en-NG', { minimumFractionDigits: 2 });

            let page = 1;

            const isOpen = (order) => ['unfulfilled', 'processing'].includes(order.fulfilment_status);
            const isPaid = (order) => order.payment_status === 'paid';

            // Which statuses an order can move to. Anything not listed is disabled.
            const nextStatuses = {
                unfulfilled: ['processing', 'shipped'],
                processing: ['unfulfilled', 'shipped'],
                shipped: ['delivered'],
                delivered: [],
                cancelled: [],
            };

            const canMoveTo = (order, status) => nextStatuses[order.fulfilment_status].includes(status)
                && (isPaid(order) || !['shipped', 'delivered'].includes(status));

            const paintRow = (row) => {
                const order = orders.get(row.dataset.id);
                const payment = row.querySelector('[data-payment]');
                const fulfilment = row.querySelector('[data-fulfilment]');
                const current = order.fulfilment_status;

                payment.className = `${badge} ${styles.payment[order.payment_status]}`;
                payment.textContent = order.payment_status;

                const selected = drafts.get(row.dataset.id) ?? current;

                fulfilment.value = selected;
                fulfilment.disabled = ['delivered', 'cancelled'].includes(current);
                fulfilment.className = 'cursor-pointer rounded-full border-0 px-3 py-1 text-xs font-medium '
                    + `disabled:cursor-default ${styles.fulfilment[selected]}`;
                row.querySelector('[data-save]').hidden = selected === current;

                for (const option of fulfilment.options) {
                    option.disabled = option.value !== current && !canMoveTo(order, option.value);
                }
            };

            const paintStats = () => {
                const all = [...orders.values()];
                const stats = {
                    total: all.length,
                    revenue: money(all.filter(isPaid).reduce((sum, order) => sum + Number(order.total), 0)),
                    open: all.filter((order) => isPaid(order) && isOpen(order)).length,
                    unpaid: all.filter((order) => order.payment_status === 'pending'
                        && order.fulfilment_status !== 'cancelled').length,
                };

                for (const [key, value] of Object.entries(stats)) {
                    document.querySelector(`[data-stat="${key}"]`).textContent = value;
                }
            };

            const chevron = (path) => '<svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
                + `stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="${path}"/></svg>`;

            // First, last and the pages around the current one, with "..." for the gaps.
            const pageNumbers = (total) => {
                if (total <= 5) return Array.from({ length: total }, (_, index) => index + 1);
                if (page <= 3) return [1, 2, 3, 4, '...', total];
                if (page >= total - 2) return [1, '...', total - 3, total - 2, total - 1, total];

                return [1, '...', page - 1, page, page + 1, '...', total];
            };

            const pageButton = (target, { label, icon, disabled = false }) => {
                const button = document.createElement('button');
                const current = !icon && target === page;

                button.type = 'button';
                button.disabled = disabled;
                button.setAttribute('aria-label', label);
                button.className = 'grid size-9 cursor-pointer place-items-center rounded-lg border text-sm font-medium '
                    + 'tabular-nums transition disabled:cursor-not-allowed disabled:opacity-40 '
                    + (current ? 'border-[#4a1834] bg-[#4a1834] text-white' : 'border-stone-200 hover:bg-stone-100');

                if (current) button.setAttribute('aria-current', 'page');
                if (icon) button.innerHTML = icon;
                else button.textContent = target;

                button.addEventListener('click', () => {
                    page = target;
                    render();
                });

                return button;
            };

            const renderPagination = (total) => {
                const items = pageNumbers(total).map((number) => {
                    if (number !== '...') return pageButton(number, { label: `Page ${number}` });

                    const gap = document.createElement('span');
                    gap.className = 'grid size-9 place-items-center text-stone-400';
                    gap.textContent = '...';

                    return gap;
                });

                byId('pagination').replaceChildren(
                    pageButton(page - 1, { label: 'Previous page', icon: chevron('m15 18-6-6 6-6'), disabled: page === 1 }),
                    ...items,
                    pageButton(page + 1, { label: 'Next page', icon: chevron('m9 18 6-6-6-6'), disabled: page === total }),
                );
            };

            const render = () => {
                const term = search.value.trim().toLowerCase().replace(/^#/, '');
                const matches = rows.filter((row) => {
                    const order = orders.get(row.dataset.id);

                    return (!term || order.customer_name.toLowerCase().includes(term) || String(order.id).includes(term))
                        && (!paymentFilter.value || order.payment_status === paymentFilter.value)
                        && (!fulfilmentFilter.value || order.fulfilment_status === fulfilmentFilter.value);
                });

                const pages = Math.max(1, Math.ceil(matches.length / PER_PAGE));
                page = Math.min(page, pages);
                const start = (page - 1) * PER_PAGE;
                const visible = new Set(matches.slice(start, start + PER_PAGE));

                rows.forEach((row) => {
                    row.hidden = !visible.has(row);
                    paintRow(row);
                });

                byId('empty').hidden = matches.length > 0;
                byId('summary').textContent = matches.length
                    ? `Showing ${start + 1} to ${start + visible.size} of ${matches.length}`
                    : 'Showing 0 orders';

                renderPagination(pages);
                paintStats();
            };

            const tbody = document.querySelector('tbody');

            tbody.addEventListener('change', (event) => {
                const select = event.target.closest('[data-fulfilment]');
                if (!select) return;

                const row = select.closest('tr');

                if (select.value === orders.get(row.dataset.id).fulfilment_status) {
                    drafts.delete(row.dataset.id);
                } else {
                    drafts.set(row.dataset.id, select.value);
                }

                paintRow(row);
            });

            tbody.addEventListener('click', (event) => {
                const button = event.target.closest('[data-save]');
                if (!button) return;

                const id = button.closest('tr').dataset.id;
                const order = orders.get(id);
                const status = drafts.get(id);

                drafts.delete(id);

                // Demo only: the change lives in the browser. Send a PATCH request here once the backend exists.
                if (status && canMoveTo(order, status)) {
                    order.fulfilment_status = status;
                    byId('notice').textContent = `Order #${id}: status changed to ${status}.`;
                }

                render();
            });

            [search, paymentFilter, fulfilmentFilter].forEach((control) => {
                control.addEventListener('input', () => {
                    page = 1;
                    render();
                });
            });

            render();
        })();
    </script>
@endpush