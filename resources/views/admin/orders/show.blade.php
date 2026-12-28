@extends('layouts.admin')

@php
    // Demo data, matching the orders list. Replace with the $order passed by your controller.
    $id = (int) request()->route('id');
    $i = 1084 - $id;
    abort_unless($i >= 0 && $i < 84, 404);

    $names = ['Amaka Obi', 'Tolu Adeyemi', 'Zainab Bello', 'Chioma Eze', 'Funke Balogun', 'Ngozi Nwosu',
        'Halima Musa', 'Ifeoma Okafor', 'Bisi Ogunleye', 'Kemi Lawal', 'Aisha Sani'];
    $states = [
        ['pending', 'unfulfilled'], ['paid', 'unfulfilled'], ['paid', 'processing'], ['paid', 'shipped'],
        ['paid', 'delivered'], ['failed', 'unfulfilled'], ['refunded', 'cancelled'],
    ];
    [$payment, $fulfilment] = $states[$i % count($states)];
    $name = $names[$i % count($names)];
    $total = 45000 + (($i * 17500) % 180000);
    $shippingFee = 5000;
    $discount = 0;
    $subtotal = $total - $shippingFee + $discount;
    $createdAt = \Illuminate\Support\Carbon::parse('2026-12-27 21:00', 'Africa/Lagos')->subHours($i * 7);
    [$firstName, $lastName] = explode(' ', $name, 2);

    // Field names follow the orders, order_items and payments migrations.
    $order = (object) [
        'id' => $id,
        'order_number' => 'HBS-' . $id,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => \Illuminate\Support\Str::slug($name, '.') . '@example.com',
        'phone' => 'Demo phone number',
        'shipping_address' => 'Demo street address',
        'shipping_city' => 'Ikeja',
        'state' => (object) ['name' => 'Lagos'],
        'subtotal' => $subtotal,
        'shipping_fee' => $shippingFee,
        'discount' => $discount,
        'total' => $total,
        'status' => $fulfilment === 'unfulfilled' ? 'pending' : $fulfilment,
        'customer_note' => 'Please call before delivery.',
        'admin_note' => null,
        'created_at' => $createdAt,
        'items' => [
            (object) ['product_name' => 'Bone straight wig', 'variant_name' => '18 inch, natural black',
                'sku' => 'DEMO-WIG-18', 'quantity' => 1, 'unit_price' => $subtotal - 10000, 'total' => $subtotal - 10000],
            (object) ['product_name' => 'Wig care kit', 'variant_name' => null,
                'sku' => 'DEMO-KIT', 'quantity' => 1, 'unit_price' => 10000, 'total' => 10000],
        ],
        'payment' => (object) [
            'reference' => 'DEMO-PAY-' . $id,
            'provider' => 'Demo provider',
            'payment_method' => 'card',
            'status' => $payment,
            'amount' => $total,
            'paid_at' => $payment === 'paid' ? $createdAt->copy()->addMinutes(3) : null,
        ],
    ];

    $paymentStyles = [
        'paid' => 'bg-emerald-50 text-emerald-700',
        'pending' => 'bg-amber-50 text-amber-700',
        'failed' => 'bg-red-50 text-red-700',
        'refunded' => 'bg-stone-100 text-stone-700',
    ];

    $card = 'rounded-xl border border-stone-200 p-5';
    $field = 'rounded-lg border border-stone-200 bg-white px-3 py-2 outline-none focus:border-[#4a1834] disabled:opacity-50';
    $button = 'inline-flex cursor-pointer disabled:cursor-default disabled:opacity-60 items-center gap-2 rounded-lg border border-stone-200 px-4 py-2 font-medium transition hover:bg-stone-50';
    $primary = 'cursor-pointer rounded-lg bg-[#4a1834] px-4 py-2 font-medium text-white transition hover:bg-[#35101f] disabled:cursor-not-allowed disabled:opacity-40';
@endphp

@section('title', 'Order ' . $order->order_number)

@section('heading', 'Order ' . $order->order_number)

@section('actions')
    <a href="{{ url('admin/orders') }}" class="{{ $button }}">
        <x-lucide-arrow-left class="size-4" aria-hidden="true" />
        Back
    </a>
    <button type="button" id="send-invoice" class="{{ $button }}"
        @disabled($order->payment->status !== 'paid')
        title="{{ $order->payment->status === 'paid' ? '' : 'Available once the order is paid' }}">
        <x-lucide-send class="size-4" aria-hidden="true" />
        <span aria-live="polite">Send invoice</span>
    </button>
@endsection

@section('admin-content')
    <div class="flex flex-wrap items-center gap-3">
        <span class="rounded-full px-3 py-1 text-xs font-medium capitalize {{ $paymentStyles[$order->payment->status] }}">
            Payment {{ $order->payment->status }}
        </span>
        <p class="text-stone-500">Placed {{ $order->created_at->format('j M Y, h:i a') }}</p>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            <section class="{{ $card }}">
                <h2 class="text-base font-semibold">Items</h2>

                <ul class="mt-3 divide-y divide-stone-100">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-4 py-3">
                            <div>
                                <p class="font-medium">{{ $item->product_name }}</p>
                                <p class="text-stone-500">
                                    {{ collect([$item->variant_name, $item->sku])->filter()->implode(' · ') }}
                                </p>
                                <p class="text-stone-500">
                                    {{ $item->quantity }} × ₦{{ number_format($item->unit_price, 2) }}
                                </p>
                            </div>
                            <p class="tabular-nums">₦{{ number_format($item->total, 2) }}</p>
                        </li>
                    @endforeach
                </ul>

                <dl class="space-y-2 border-t border-stone-200 pt-3">
                    @foreach (['Subtotal' => $order->subtotal, 'Shipping fee' => $order->shipping_fee, 'Discount' => -$order->discount] as $label => $amount)
                        @if ($amount != 0)
                            <div class="flex justify-between text-stone-500">
                                <dt>{{ $label }}</dt>
                                <dd class="tabular-nums">{{ $amount < 0 ? '-' : '' }}₦{{ number_format(abs($amount), 2) }}</dd>
                            </div>
                        @endif
                    @endforeach
                    <div class="flex justify-between text-base font-semibold">
                        <dt>Total</dt>
                        <dd class="tabular-nums">₦{{ number_format($order->total, 2) }}</dd>
                    </div>
                </dl>
            </section>

            <section class="{{ $card }}">
                <h2 class="text-base font-semibold">Fulfilment</h2>

                <ol id="steps" class="mt-4 grid grid-cols-4 gap-2 text-xs">
                    @foreach (['pending', 'processing', 'shipped', 'delivered'] as $step)
                        <li data-step="{{ $step }}" class="border-t-4 pt-2 capitalize">{{ $step === 'pending' ? 'Unfulfilled' : $step }}</li>
                    @endforeach
                </ol>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <select id="status" aria-label="Fulfilment status" class="{{ $field }} capitalize">
                        @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $option)
                            <option value="{{ $option }}">{{ $option === 'pending' ? 'Unfulfilled' : ucfirst($option) }}</option>
                        @endforeach
                    </select>
                    <button type="button" id="save-status" class="{{ $primary }}" hidden>Save</button>
                </div>

                @if ($order->payment->status !== 'paid')
                    <p class="mt-2 text-stone-500">This order can be shipped once it is paid.</p>
                @endif

                <p id="notice" role="status" class="mt-3 text-stone-600"></p>
            </section>
        </div>

        <div class="min-w-0 space-y-6">
            <section class="{{ $card }} break-words">
                <h2 class="text-base font-semibold">Customer</h2>
                <p class="mt-3 font-medium">{{ $order->first_name }} {{ $order->last_name }}</p>
                <p class="text-stone-500">{{ $order->email }}</p>
                <p class="text-stone-500">{{ $order->phone }}</p>

                <h3 class="mt-4 font-medium">Delivery address</h3>
                <p class="text-stone-500">{{ $order->shipping_address }}</p>
                <p class="text-stone-500">
                    {{ collect([$order->shipping_city, $order->state?->name])->filter()->implode(', ') }}
                </p>
            </section>

            <section class="{{ $card }} break-words">
                <h2 class="text-base font-semibold">Payment</h2>
                <dl class="mt-3 space-y-2">
                    @foreach ([
                        'Reference' => $order->payment->reference,
                        'Provider' => $order->payment->provider,
                        'Method' => ucfirst($order->payment->payment_method),
                        'Amount' => '₦' . number_format($order->payment->amount, 2),
                        'Paid at' => $order->payment->paid_at?->format('j M Y, h:i a') ?? 'Not paid',
                    ] as $label => $value)
                        <div class="flex flex-wrap justify-between gap-2">
                            <dt class="text-stone-500">{{ $label }}</dt>
                            <dd>{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            @if ($order->customer_note || $order->admin_note)
                <section class="{{ $card }} break-words">
                    <h2 class="text-base font-semibold">Notes</h2>
                    @if ($order->customer_note)
                        <p class="mt-3 font-medium">From customer</p>
                        <p class="text-stone-500">{{ $order->customer_note }}</p>
                    @endif
                    @if ($order->admin_note)
                        <p class="mt-3 font-medium">Admin</p>
                        <p class="text-stone-500">{{ $order->admin_note }}</p>
                    @endif
                </section>
            @endif

            <button type="button" id="cancel"
                class="w-full cursor-pointer rounded-lg border border-red-200 px-4 py-2 font-medium text-red-600 transition hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-40">
                Cancel order
            </button>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const paid = @json($order->payment->status === 'paid');
            let current = @json($order->status);

            // Which statuses the order can move to. Cancelling has its own button.
            const nextStatuses = {
                pending: ['processing', 'shipped'],
                processing: ['pending', 'shipped'],
                shipped: ['delivered'],
                delivered: [],
                cancelled: [],
            };

            const byId = (id) => document.getElementById(id);
            const select = byId('status');
            const save = byId('save-status');
            const cancel = byId('cancel');
            const notice = byId('notice');

            const sendInvoice = byId('send-invoice');
            let invoiceSent = false;

            const canMoveTo = (status) => nextStatuses[current].includes(status)
                && (paid || !['shipped', 'delivered'].includes(status));

            const render = () => {
                select.value = current;
                select.disabled = ['delivered', 'cancelled'].includes(current);
                save.hidden = true;

                for (const option of select.options) {
                    option.disabled = option.value !== current && !canMoveTo(option.value);
                }

                const steps = [...document.querySelectorAll('[data-step]')];
                const reached = steps.findIndex((step) => step.dataset.step === current);

                steps.forEach((step, index) => {
                    step.classList.toggle('border-[#4a1834]', index <= reached);
                    step.classList.toggle('font-semibold', index === reached);
                    step.classList.toggle('border-stone-200', index > reached);
                    step.classList.toggle('text-stone-500', index > reached);
                });

                sendInvoice.disabled = !paid || invoiceSent;
                cancel.disabled = !['pending', 'processing'].includes(current);
            };

            // Demo only: changes reset on refresh. Send PATCH requests here once the backend exists.
            select.addEventListener('change', () => {
                save.hidden = select.value === current;
            });

            save.addEventListener('click', () => {
                if (!canMoveTo(select.value)) return render();

                current = select.value;
                notice.textContent = `Status changed to ${select.selectedOptions[0].textContent}.`;
                render();
            });

            cancel.addEventListener('click', () => {
                if (!confirm('Cancel this order? This does not refund the customer.')) return;

                current = 'cancelled';
                notice.textContent = 'Order cancelled.';
                render();
            });

            // Demo only: no email is sent. Call a POST route that queues the invoice mail here.
            sendInvoice.addEventListener('click', () => {
                if (!confirm(`Send invoice to ${@json($order->email)}?`)) return;

                invoiceSent = true;
                sendInvoice.querySelector('span').textContent = 'Invoice sent (demo)';
                render();
            });

            render();
        })();
    </script>
@endpush