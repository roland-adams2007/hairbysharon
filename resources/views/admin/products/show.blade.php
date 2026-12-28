@extends('layouts.admin')

@php
    // Demo data, matching the products list. Replace with the $product passed by your controller.
    $id = (int) request()->route('id');

    $names = [
        'Bone Straight Wig' => 'Wigs', 'Body Wave Wig' => 'Wigs', 'Curly Bob Wig' => 'Wigs',
        'Pixie Cut Wig' => 'Wigs', 'Deep Wave Bundle' => 'Bundles', 'Straight Bundle' => 'Bundles',
        'HD Lace Closure' => 'Closures', 'Lace Frontal' => 'Closures', 'Wig Care Kit' => 'Hair care',
        'Edge Control' => 'Hair care', 'Silk Bonnet' => 'Accessories', 'Wig Stand' => 'Accessories',
    ];
    abort_unless($id >= 1 && $id <= count($names), 404);

    $i = $id - 1;
    $name = array_keys($names)[$i];
    $stock = [14, 3, 0, 22, 8, 5, 31, 0][$i % 8];

    // Field names follow the products, product_variants and product_reviews migrations.
    $product = (object) [
        'id' => $id,
        'name' => $name,
        'slug' => \Illuminate\Support\Str::slug($name),
        'category' => (object) ['name' => $names[$name]],
        'description' => 'Demo description for ' . $name . '.',
        'is_featured' => $i % 4 === 0,
        'is_active' => $i % 5 !== 3,
        'sort_order' => $i,
        'updated_at' => \Illuminate\Support\Carbon::parse('2026-12-27 18:00', 'Africa/Lagos')->subDays($i),
        'variants' => collect(range(0, $i % 3))->map(fn (int $v) => (object) [
            'name' => $i % 3 === 0 ? 'Default' : (14 + $v * 4) . ' inch',
            'sku' => 'DEMO-' . $id . '-' . ($v + 1),
            'price' => 12000 + ($i * 9500) + ($v * 7500),
            'compare_price' => $v === 0 ? 17000 + ($i * 9500) : null,
            'stock' => $stock,
            'reserved_stock' => 0,
            'is_active' => true,
        ]),
        'reviews' => collect([
            (object) ['id' => 1, 'name' => 'Demo customer', 'rating' => 5, 'review' => 'Demo review text.',
                'is_verified_purchase' => true, 'is_approved' => true],
            (object) ['id' => 2, 'name' => 'Demo shopper', 'rating' => 3, 'review' => 'Another demo review.',
                'is_verified_purchase' => false, 'is_approved' => false],
        ]),
    ];

    $card = 'rounded-xl border border-stone-200 p-5';
    $field = 'w-full rounded-lg border border-stone-200 bg-white px-3 py-2 outline-none focus:border-[#4a1834]';
    $button = 'inline-flex cursor-pointer items-center gap-2 rounded-lg border border-stone-200 px-4 py-2 font-medium transition hover:bg-stone-50';
    $primary = 'cursor-pointer rounded-lg bg-[#4a1834] px-4 py-2 font-medium text-white transition hover:bg-[#35101f]';
@endphp

@section('title', $product->name)

@section('heading', $product->name)

@section('actions')
    <a href="{{ url('admin/products') }}" class="{{ $button }}">
        <x-lucide-arrow-left class="size-4" aria-hidden="true" />
        Back
    </a>
    <a href="{{ url('admin/products/' . $product->id . '/edit') }}" class="{{ $primary }} inline-flex items-center gap-2">
        <x-lucide-pencil class="size-4" aria-hidden="true" />
        Edit
    </a>
@endsection

@section('admin-content')
    <div class="grid items-start gap-6 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            <section class="{{ $card }} flex flex-col gap-5 sm:flex-row">
                <div class="grid aspect-square w-full shrink-0 place-items-center rounded-lg bg-stone-100 text-stone-400 sm:w-44">
                    <x-lucide-image class="size-10" aria-hidden="true" />
                </div>
                <div class="min-w-0 break-words">
                    <h2 class="text-base font-semibold">Description</h2>
                    <p class="mt-2 text-stone-600">{{ $product->description ?: 'No description yet.' }}</p>

                    <dl class="mt-4 space-y-1 text-stone-500">
                        <div>
                            <dt class="inline">Category:</dt>
                            <dd class="inline text-stone-900">{{ $product->category?->name ?? 'Uncategorised' }}</dd>
                        </div>
                        <div>
                            <dt class="inline">Slug:</dt>
                            <dd class="inline text-stone-900">{{ $product->slug }}</dd>
                        </div>
                        <div>
                            <dt class="inline">Sort order:</dt>
                            <dd class="inline text-stone-900">{{ $product->sort_order }}</dd>
                        </div>
                        <div>
                            <dt class="inline">Last updated:</dt>
                            <dd class="inline text-stone-900">{{ $product->updated_at->format('j M Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="overflow-hidden rounded-xl border border-stone-200">
                <h2 class="px-5 py-4 text-base font-semibold">Variants</h2>

                <div class="overflow-x-auto">
                    <table class="w-full whitespace-nowrap text-left">
                        <thead class="border-y border-stone-200 bg-stone-50 text-stone-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-medium">Variant</th>
                                <th scope="col" class="px-5 py-3 font-medium">Price</th>
                                <th scope="col" class="px-5 py-3 font-medium">Stock</th>
                                <th scope="col" class="px-5 py-3 font-medium">Reserved</th>
                                <th scope="col" class="px-5 py-3 font-medium">Available</th>
                                <th scope="col" class="px-5 py-3 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($product->variants as $variant)
                                <tr>
                                    <td class="px-5 py-3">
                                        <p class="font-medium">{{ $variant->name }}</p>
                                        <p class="text-xs text-stone-500">{{ $variant->sku ?? 'No SKU' }}</p>
                                    </td>
                                    <td class="px-5 py-3 tabular-nums">
                                        ₦{{ number_format($variant->price) }}
                                        @if ($variant->compare_price > $variant->price)
                                            <del class="block text-xs text-stone-400">₦{{ number_format($variant->compare_price) }}</del>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3 tabular-nums">{{ $variant->stock }}</td>
                                    <td class="px-5 py-3 tabular-nums">{{ $variant->reserved_stock }}</td>
                                    <td class="px-5 py-3 font-medium tabular-nums">
                                        {{ max(0, $variant->stock - $variant->reserved_stock) }}
                                    </td>
                                    <td class="px-5 py-3">{{ $variant->is_active ? 'Active' : 'Hidden' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-stone-500">No variants yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="{{ $card }}">
                <h2 class="text-base font-semibold">Reviews</h2>

                <ul class="mt-2 divide-y divide-stone-100">
                    @forelse ($product->reviews as $review)
                        <li class="flex flex-wrap items-start justify-between gap-3 py-3">
                            <div class="min-w-0">
                                <p class="font-medium">
                                    {{ $review->name }}
                                    <span class="font-normal text-stone-500">
                                        {{ $review->rating }}/5{{ $review->is_verified_purchase ? ', verified purchase' : '' }}
                                    </span>
                                </p>
                                <p class="break-words text-stone-600">{{ $review->review }}</p>
                            </div>

                            @if ($review->is_approved)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Approved</span>
                            @else
                                <button type="button" data-approve class="{{ $button }}">Approve</button>
                            @endif
                        </li>
                    @empty
                        <li class="py-6 text-center text-stone-500">No reviews yet.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <form id="visibility" class="{{ $card }} space-y-4">
            <h2 class="text-base font-semibold">Visibility</h2>

            <label class="block">
                <span class="mb-1 block text-stone-500">Status</span>
                <select name="is_active" class="{{ $field }}">
                    <option value="1" @selected($product->is_active)>Active</option>
                    <option value="0" @selected(! $product->is_active)>Hidden</option>
                </select>
            </label>

            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_featured" class="size-4 accent-[#4a1834]" @checked($product->is_featured)>
                Featured product
            </label>

            <button type="submit" id="save" class="{{ $primary }} w-full" hidden>Save</button>
            <p id="notice" role="status" class="text-stone-600"></p>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const form = document.getElementById('visibility');
            const save = document.getElementById('save');
            const notice = document.getElementById('notice');
            const read = () => `${form.elements.is_active.value}:${form.elements.is_featured.checked}`;

            let saved = read();

            form.addEventListener('change', () => {
                save.hidden = read() === saved;
                notice.textContent = '';
            });

            // Demo only: changes reset on refresh. Send a PATCH request here once the backend exists.
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                saved = read();
                save.hidden = true;
                notice.textContent = 'Changes saved (demo).';
            });

            document.querySelectorAll('[data-approve]').forEach((button) => {
                button.addEventListener('click', () => {
                    button.textContent = 'Approved (demo)';
                    button.disabled = true;
                });
            });
        })();
    </script>
@endpush