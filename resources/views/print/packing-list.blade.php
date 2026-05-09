<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dispatch_Order_{{ $customerName }}_{{ $orderDate }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
            }
        }

        @page {
            size: A4;
            margin: 1cm;
        }

        /* THE FIX: Force the table to behave like a grid */
        .packing-table {
            table-layout: fixed;
            /* Prevents columns from dancing */
            width: 100%;
        }

        /* Force columns to be exactly 1/3 of the page width */
        .product-col {
            width: 23%;
        }

        .qty-col {
            width: 5%;
        }

        .spacer-col {
            width: 5.33%;
        }

        /* Adds visual gap between the 3 main sections */
    </style>
</head>

<body class="bg-gray-100 p-8" onload="window.print()">
    <div class="max-w-4xl mx-auto bg-white p-10 shadow-lg min-h-[29cm]">
        <div class="text-center border-b-2 border-black pb-4 mb-6">
            <h1 class="text-3xl font-black uppercase tracking-tighter">Dispatch Order Packing List</h1>
        </div>

        <div class="flex justify-between mb-8 text-sm font-bold">
            <div>
                <p>Date: {{ \Carbon\Carbon::parse($orderDate)->format('d, M, Y') }}</p>
                <p>Sent To: {{ $customerName }}</p>
            </div>
            <div class="text-right">
                <p class="text-lg">FOUR SQUARE®</p>
                <p class="text-[10px] tracking-widest text-gray-500 uppercase">Bombay Thread Works</p>
            </div>
        </div>

        <table class="w-full border-collapse border-t border-b border-black text-[11px] packing-table">
            <thead>
                <tr class="border-b border-black text-left">
                    <th class="py-2 product-col">Product</th>
                    <th class="py-2 qty-col text-center">B</th>
                    <th class="py-2 qty-col text-center">C</th>
                    <th class="py-2 product-col border-l border-black pl-4">Product</th>
                    <th class="py-2 qty-col text-center">B</th>
                    <th class="py-2 qty-col text-center">C</th>
                    <th class="py-2 product-col border-l border-black pl-4">Product</th>
                    <th class="py-2 qty-col text-center">B</th>
                    <th class="py-2 qty-col text-center">C</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items->chunk(3) as $chunk)
                    <tr class="border-b border-gray-100">
                        @foreach ($chunk as $item)
                            @php
                                $parsed = json_decode($item->additional_info, true);
                                if (is_array($parsed) && isset($parsed['boxes'])) {
                                    // New JSON format
                                    $b = $parsed['boxes'];
                                    $c = $parsed['cones'];
                                } else {
                                    // Legacy "Boxes: X, Cones: Y" format fallback
                                    preg_match_all('/\d+/', $item->additional_info ?? '', $matches);
                                    $b = $matches[0][0] ?? 0;
                                    $c = $matches[0][1] ?? 0;
                                }
                            @endphp
                            <td class="py-1.5 font-medium truncate">({{ $item->thread_type }}) {{ $item->shade_code }}
                            </td>
                            <td class="py-1.5 text-center">{{ $b }}</td>
                            <td class="py-1.5 text-center">{{ $c }}</td>
                        @endforeach
                        {{-- Fill empty cells if chunk is less than 3 --}}
                        @for ($i = count($chunk); $i < 3; $i++)
                            <td colspan="3" class="border-l border-black"></td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-6 flex justify-between font-black text-sm border-t-2 border-black pt-2">
            <span>TOTAL UNITS:</span>
            <span>{{ number_format($items->sum('qty_out')) }}</span>
        </div>

        <div class="mt-20 flex justify-between text-[10px] font-bold uppercase text-gray-400">
            <div>Authorized Signatory</div>
            <div>Receiver's Signature</div>
        </div>
    </div>
</body>

</html>
