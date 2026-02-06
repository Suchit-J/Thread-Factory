<div class="print-only-container p-10 bg-white font-sans text-black">
    <div class="text-center border-b-2 border-black pb-4 mb-6">
        <h1 class="text-3xl font-bold uppercase tracking-tighter">Dispatch Order Packing List</h1>
    </div>

    <div class="flex justify-between mb-8 text-sm">
        <div>
            <p><strong>Date:</strong> {{ $orderDate }}</p>
            <p><strong>Sent To:</strong> {{ $customerName }}</p>
        </div>
        <div class="text-right">
            <p><strong>FOUR SQUARE® THREADS</strong></p>
            <p>Bombay Thread Works</p>
        </div>
    </div>

    <table class="w-full border-collapse border-t border-b border-black text-xs">
        <thead>
            <tr class="border-b border-black">
                <th class="text-left py-2">Product</th>
                <th class="text-center py-2">B</th>
                <th class="text-center py-2">C</th>
                <th class="border-l border-black pl-4 text-left py-2">Product</th>
                <th class="text-center py-2">B</th>
                <th class="text-center py-2">C</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items->chunk(2) as $chunk)
            <tr class="border-b border-gray-100">
                @foreach($chunk as $item)
                <td class="py-2">({{ $item->thread_type }}) {{ $item->shade_code }}</td>
                <td class="py-2 text-center">{{ explode(':', explode(' ', $item->additional_info)[0])[1] }}</td>
                <td class="py-2 text-center">{{ explode(':', explode(' ', $item->additional_info)[1])[1] }}</td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-6 flex justify-between font-bold border-t-2 border-black pt-2">
        <span>Total:</span>
        <span>{{ $items->sum('qty_out') }}</span>
    </div>
</div>
