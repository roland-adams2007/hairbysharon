@extends('layouts.admin')

@section('title', 'Products')

@section('heading', 'Products')

@section('actions')
    <a href="{{ url('admin/products/create') }}"
        class="inline-flex items-center gap-2 rounded-lg bg-[#4a1834] px-4 py-2 font-medium text-white transition hover:bg-[#35101f]">
        <x-lucide-plus class="size-4" aria-hidden="true" />
        New product
    </a>
@endsection

@section('admin-content')
    @php
        // Demo data, shaped like the products, categories and product_variants tables.
        $names = [
            'Bone Straight Wig' => 'Wigs', 'Body Wave Wig' => 'Wigs', 'Curly Bob Wig' => 'Wigs',
            'Pixie Cut Wig' => 'Wigs', 'Deep Wave Bundle' => 'Bundles', 'Straight Bundle' => 'Bundles',
            'HD Lace Closure' => 'Closures', 'Lace Frontal' => 'Closures', 'Wig Care Kit' => 'Hair care',
            'Edge Control' => 'Hair care', 'Silk Bonnet' => 'Accessories', 'Wig Stand' => 'Accessories',
        ];
        $stockLevels = [14, 3, 0, 22, 8, 5, 31, 0];

        $products = collect(array_keys($names))->map(function (string $name, int $i) use ($names, $stockLevels) {
            $variants = collect(range(0, $i % 3))->map(fn (int $v) => (object) [
                'price' => 12000 + ($i * 9500) + ($v * 7500),
                'stock' => $stockLevels[$i % count($stockLevels)],
                'reserved_stock' => 0,
            ]);

            return (object) [
                'id' => $i + 1,
                'name' => $name,
                'category' => (object) ['name' => $names[$name]],
                'variants' => $variants,
                'is_featured' => $i % 4 === 0,
                'is_active' => $i % 5 !== 3,
            ];
        });

        // One flat row per product, with price and stock worked out from its variants.
        $rows = $products->map(function ($product) {
            $available = $product->variants->sum(fn ($v) => max(0, $v->stock - $v->reserved_stock));

            return [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category?->name ?? 'Uncategorised',
                'variants' => $product->variants->count(),
                'min_price' => $product->variants->min('price'),
                'max_price' => $product->variants->max('price'),
                'available' => $available,
                'stock' => $available === 0 ? 'out' : ($available <= 10 ? 'low' : 'in'),
                'featured' => $product->is_featured,
                'status' => $product->is_active ? 'active' : 'hidden',
            ];
        });

        $stockStyles = [
            'in' => ['In stock', 'bg-emerald-50 text-emerald-700'],
            'low' => ['Low stock', 'bg-amber-50 text-amber-700'],
            'out' => ['Out of stock', 'bg-red-50 text-red-700'],
        ];

        $statusStyles = [
            'active' => 'bg-emerald-50 text-emerald-700',
            'hidden' => 'bg-stone-100 text-stone-700',
        ];

        $cards = [
            ['total', 'Total Products', 'In your catalogue', 'package'],
            ['active', 'Active', 'Visible in the store', 'eye'],
            ['low', 'Low Stock', '10 units or fewer', 'triangle-alert'],
            ['out', 'Out of Stock', 'Needs restocking', 'circle-x'],
        ];

        $field = 'rounded-lg border border-stone-200 bg-white px-3 py-2 outline-none focus:border-[#4a1834]';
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
            <input type="search" id="search" placeholder="Search products" aria-label="Search products"
                autocomplete="off" class="{{ $field }} w-full min-w-0 sm:w-auto sm:flex-1">

            <select id="category-filter" aria-label="Filter by category" class="{{ $field }} flex-1 sm:flex-none">
                <option value="">All categories</option>
                @foreach ($rows->pluck('category')->unique()->sort() as $category)
                    <option value="{{ $category }}">{{ $category }}</option>
                @endforeach
            </select>

            <select id="stock-filter" aria-label="Filter by stock" class="{{ $field }} flex-1 sm:flex-none">
                <option value="">All stock</option>
                @foreach ($stockStyles as $value => [$label])
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>

            <select id="status-filter" aria-label="Filter by status" class="{{ $field }} flex-1 sm:flex-none">
                <option value="">All statuses</option>
                <option value="active">Active</option>
                <option value="hidden">Hidden</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full whitespace-nowrap text-left">
                <thead class="border-y border-stone-200 bg-stone-50 text-stone-500">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">Product</th>
                        <th scope="col" class="px-4 py-3 font-medium">Category</th>
                        <th scope="col" class="px-4 py-3 font-medium">Price</th>
                        <th scope="col" class="px-4 py-3 font-medium">Stock</th>
                        <th scope="col" class="px-4 py-3 font-medium">Status</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($rows as $row)
                        <tr data-id="{{ $row['id'] }}" class="hover:bg-stone-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-stone-100 text-stone-400">
                                        <x-lucide-image class="size-5" aria-hidden="true" />
                                    </span>
                                    <div>
                                        <p class="flex items-center gap-1.5 font-semibold">
                                            {{ $row['name'] }}
                                            @if ($row['featured'])
                                                <span class="rounded bg-[#4a1834]/10 px-1.5 text-xs font-medium text-[#4a1834]">Featured</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-stone-500">
                                            {{ $row['variants'] }} {{ \Illuminate\Support\Str::plural('variant', $row['variants']) }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $row['category'] }}</td>
                            <td class="px-4 py-3 tabular-nums">
                                @if ($row['min_price'] === null)
                                    Not set
                                @else
                                    ₦{{ number_format($row['min_price']) }}
                                    @if ($row['max_price'] > $row['min_price'])
                                        to ₦{{ number_format($row['max_price']) }}
                                    @endif
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $stockStyles[$row['stock']][1] }}">
                                    {{ $stockStyles[$row['stock']][0] }}
                                </span>
                                <p class="mt-1 text-xs text-stone-500">{{ $row['available'] }} available</p>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <select data-status aria-label="Status of {{ $row['name'] }}">
                                        <option value="active" class="bg-white text-stone-900">Active</option>
                                        <option value="hidden" class="bg-white text-stone-900">Hidden</option>
                                    </select>
                                    <button type="button" data-save hidden
                                        class="cursor-pointer rounded-lg bg-[#4a1834] px-3 py-1 text-xs font-medium text-white hover:bg-[#35101f]">
                                        Save
                                    </button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ url('admin/products/' . $row['id']) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-stone-200 px-3 py-1.5 font-medium transition hover:bg-stone-50">
                                    <x-lucide-eye class="size-4" aria-hidden="true" />
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p id="empty" hidden class="py-12 text-center text-stone-500">No products match.</p>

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
            const PER_PAGE = 8;
            const products = new Map(@json($rows->values()).map((product) => [String(product.id), product]));
            const statusStyles = @json($statusStyles);

            const byId = (id) => document.getElementById(id);
            const rows = [...document.querySelectorAll('tr[data-id]')];
            const tbody = document.querySelector('tbody');
            const search = byId('search');
            const categoryFilter = byId('category-filter');
            const stockFilter = byId('stock-filter');
            const statusFilter = byId('status-filter');
            // Selected in the dropdown but not saved yet, keyed by product id.
            const drafts = new Map();

            let page = 1;

            const paintRow = (row) => {
                const current = products.get(row.dataset.id).status;
                const selected = drafts.get(row.dataset.id) ?? current;
                const select = row.querySelector('[data-status]');

                select.value = selected;
                select.className = `cursor-pointer rounded-full border-0 px-3 py-1 text-xs font-medium ${statusStyles[selected]}`;
                row.querySelector('[data-save]').hidden = selected === current;
            };

            const paintStats = () => {
                const all = [...products.values()];
                const stats = {
                    total: all.length,
                    active: all.filter((product) => product.status === 'active').length,
                    low: all.filter((product) => product.stock === 'low').length,
                    out: all.filter((product) => product.stock === 'out').length,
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
                const term = search.value.trim().toLowerCase();
                const matches = rows.filter((row) => {
                    const product = products.get(row.dataset.id);

                    return product.name.toLowerCase().includes(term)
                        && (!categoryFilter.value || product.category === categoryFilter.value)
                        && (!stockFilter.value || product.stock === stockFilter.value)
                        && (!statusFilter.value || product.status === statusFilter.value);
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
                    : 'Showing 0 products';

                renderPagination(pages);
                paintStats();
            };

            tbody.addEventListener('change', (event) => {
                const select = event.target.closest('[data-status]');
                if (!select) return;

                const row = select.closest('tr');

                if (select.value === products.get(row.dataset.id).status) {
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
                const product = products.get(id);

                // Demo only: the change lives in the browser. Send a PATCH request here once the backend exists.
                product.status = drafts.get(id) ?? product.status;
                drafts.delete(id);
                byId('notice').textContent = `${product.name} is now ${product.status}.`;
                render();
            });

            [search, categoryFilter, stockFilter, statusFilter].forEach((control) => {
                control.addEventListener('input', () => {
                    page = 1;
                    render();
                });
            });

            render();
        })();
    </script>
@endpush