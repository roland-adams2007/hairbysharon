@extends('layouts.admin')

@section('title', 'Dashboard')

@section('heading', 'Dashboard')

@section('actions')
    <a href="{{ url('admin/orders') }}"
        class="rounded-lg border border-stone-200 px-4 py-2 font-medium transition hover:bg-stone-50">
        Orders
    </a>
    <a href="{{ url('admin/products/create') }}"
        class="inline-flex items-center gap-2 rounded-lg bg-[#4a1834] px-4 py-2 font-medium text-white transition hover:bg-[#35101f]">
        <x-lucide-plus class="size-4" aria-hidden="true" />
        New product
    </a>
@endsection

@section('admin-content')
    @php
        $stats = $stats ?? ['orders' => 0, 'products' => 0, 'customers' => 0];
        $orders = $orders ?? collect();
        $hourlyRevenue = collect($hourlyRevenue ?? []);
        $revenue = $hourlyRevenue->sum('total');
        $bestHour = $hourlyRevenue->sortByDesc('total')->first();
        $peak = $hourlyRevenue->max('total') ?: 1;

        $activeHours = $hourlyRevenue->where('total', '>', 0)->count();

        $cards = [
            ['Total Orders', number_format($stats['orders']), 'Orders in your store', 'admin/orders', 'shopping-bag'],
            ['Products', number_format($stats['products']), 'Items in your catalogue', 'admin/products', 'package'],
            [
                'Customers',
                number_format($stats['customers']),
                'People in your customer list',
                'admin/customers',
                'users',
            ],
            ['Sales Hours', $activeHours, 'Hours with sales, last 24', null, 'clock'],
        ];

        $statusStyles = [
            'paid' => 'bg-emerald-50 text-emerald-700',
            'completed' => 'bg-emerald-50 text-emerald-700',
            'delivered' => 'bg-emerald-50 text-emerald-700',
            'pending' => 'bg-amber-50 text-amber-700',
            'processing' => 'bg-sky-50 text-sky-700',
            'shipped' => 'bg-sky-50 text-sky-700',
            'cancelled' => 'bg-red-50 text-red-700',
            'failed' => 'bg-red-50 text-red-700',
        ];
    @endphp

    <section>
        <h2 class="text-base font-semibold">Business overview</h2>

        <div class="mt-4 grid gap-4 lg:grid-cols-2">
            <div class="flex flex-col overflow-hidden rounded-xl border border-stone-200">
                <div class="p-5">
                    <div class="flex items-center justify-between text-stone-500">
                        <h3 class="text-base">Revenue</h3>
                        <x-lucide-wallet class="size-4" aria-hidden="true" />
                    </div>
                    <p class="mt-3 break-words text-3xl font-medium tabular-nums">
                        ₦{{ number_format($revenue, 2) }}
                    </p>
                    <div class="mt-3 flex flex-wrap justify-between gap-2">
                        <p class="text-stone-500">Last 24 hours</p>
                        <a href="{{ url('admin/orders') }}" class="font-medium text-[#4a1834] hover:underline">
                            View orders
                        </a>
                    </div>
                </div>

                <div
                    class="flex flex-1 flex-wrap items-center justify-between gap-3 border-t border-stone-200 bg-stone-50 p-5">
                    <div>
                        <p class="font-medium">Best hour</p>
                        <p class="text-stone-500">{{ $revenue > 0 ? $bestHour['label'] : 'No sales yet' }}
                        </p>
                    </div>
                    <p class="text-base font-semibold tabular-nums">
                        ₦{{ number_format($revenue > 0 ? $bestHour['total'] : 0, 2) }}
                    </p>
                </div>
            </div>

            {{-- gap-px over a grey background draws the inner dividers --}}
            <div class="grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-stone-200 bg-stone-200">
                @foreach ($cards as [$label, $value, $hint, $path, $icon])
                    <{{ $path ? 'a' : 'div' }} @if ($path) href="{{ url($path) }}" @endif
                        @class([
                            'min-w-0 bg-white p-5',
                            'transition hover:bg-stone-50' => $path,
                        ])>
                        <span class="flex items-start justify-between gap-2 text-base text-stone-500">
                            {{ $label }}
                            <x-dynamic-component :component="'lucide-' . $icon" class="size-4 shrink-0" aria-hidden="true" />
                        </span>
                        <span class="mt-3 block truncate text-2xl font-semibold tabular-nums">{{ $value }}</span>
                        <span class="mt-1 block text-stone-500">{{ $hint }}</span>
                        </{{ $path ? 'a' : 'div' }}>
                @endforeach
            </div>
        </div>
    </section>

    @if ($revenue > 0)
        <section class="rounded-xl border border-stone-200 p-5">
            <h2 class="text-base font-semibold">Revenue by hour</h2>

            <div class="mt-6 flex h-48 gap-1 border-b border-stone-200">
                @foreach ($hourlyRevenue as $hour)
                    <div class="group flex h-full flex-1 items-end" role="img"
                        aria-label="{{ $hour['label'] }}: ₦{{ number_format($hour['total']) }}"
                        title="{{ $hour['label'] }}: ₦{{ number_format($hour['total']) }}">
                        <div @class([
                            'w-full rounded-t bg-[#4a1834]/80 transition group-hover:bg-[#4a1834]',
                            'min-h-1' => $hour['total'] > 0,
                        ]) style="height: {{ ($hour['total'] / $peak) * 100 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-1 text-xs text-stone-500" aria-hidden="true">
                @foreach ($hourlyRevenue as $hour)
                    <span class="w-0 flex-1 whitespace-nowrap">
                        {{ $loop->index % 6 === 0 ? $hour['label'] : '' }}
                    </span>
                @endforeach
            </div>
        </section>
    @endif

    <section class="min-w-0 overflow-hidden rounded-xl border border-stone-200">
        <div class="flex items-center justify-between gap-4 px-5 py-4">
            <h2 class="text-base font-semibold">Recent orders</h2>
            <a href="{{ url('admin/orders') }}"
                class="rounded-lg border border-stone-200 px-3 py-1.5 font-medium transition hover:bg-stone-50">
                View orders
            </a>
        </div>

        @if ($orders->isEmpty())
            <p class="border-t border-stone-200 py-12 text-center text-stone-500">No orders yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap text-left">
                    <thead class="border-y border-stone-200 bg-stone-50 text-stone-500">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-medium">Order</th>
                            <th scope="col" class="px-5 py-3 font-medium">Date &amp; time</th>
                            <th scope="col" class="px-5 py-3 font-medium">Status</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium">Total</th>
                            <th scope="col" class="px-5 py-3 text-right font-medium">Manage</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($orders as $order)
                            @php
                                $status =
                                    $order->status instanceof \BackedEnum
                                        ? $order->status->value
                                        : (string) $order->status;

                                $placedAt = empty($order->created_at)
                                    ? null
                                    : \Illuminate\Support\Carbon::parse($order->created_at)->timezone('Africa/Lagos');
                            @endphp
                            <tr class="hover:bg-stone-50">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="grid size-10 shrink-0 place-items-center rounded-lg bg-[#4a1834]/10 font-semibold uppercase text-[#4a1834]"
                                            aria-hidden="true">
                                            {{ mb_substr($order->customer_name ?? '', 0, 1) }}
                                        </span>
                                        <div>
                                            <p class="font-semibold">{{ $order->customer_name }}</p>
                                            <p class="text-stone-500">#{{ $order->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-stone-500">
                                    {{ $placedAt?->format('j M Y, h:i a') ?? 'Not available' }}
                                </td>
                                <td class="px-5 py-3">
                                    <span
                                        class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium capitalize {{ $statusStyles[strtolower($status)] ?? 'bg-stone-100 text-stone-700' }}">
                                        {{ $status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right tabular-nums">
                                    ₦{{ number_format($order->total, 2) }}
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ url('admin/orders/' . $order->id) }}"
                                        class="inline-flex items-center gap-1 font-medium text-[#4a1834] hover:underline"
                                        aria-label="Manage order #{{ $order->id }}">
                                        Manage
                                        <x-lucide-arrow-up-right class="size-4" aria-hidden="true" />
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
