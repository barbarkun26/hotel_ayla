<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - {{ $booking->booking_code }}</title>
    <!-- Fonts (Outfit) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        body {
            font-family: 'Outfit', sans-serif;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #fff !important;
                color: #000 !important;
            }
            .invoice-box {
                border: none !important;
                box-shadow: none !important;
                background: #fff !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 antialiased min-h-screen py-12 px-4">
    <!-- Back and Print Buttons (no-print) -->
    <div class="max-w-3xl mx-auto mb-6 flex justify-between items-center no-print">
        <a href="{{ route('fo.dashboard') }}" class="flex items-center gap-2 text-sm text-slate-400 hover:text-slate-200 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Dashboard
        </a>
        <button onclick="window.print()" class="flex items-center gap-2 bg-teal-500 hover:bg-teal-400 text-slate-950 px-4 py-2 rounded-xl font-bold transition shadow-lg shadow-teal-500/10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Print Invoice
        </button>
    </div>

    <!-- Invoice Content -->
    <div class="max-w-3xl mx-auto bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl invoice-box">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-slate-800 pb-8 gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-teal-500 to-emerald-400 flex items-center justify-center font-bold text-slate-950 text-xl shadow-lg shadow-teal-500/20">
                        O
                    </div>
                    <div>
                        <h1 class="font-extrabold text-2xl tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-400">HOTEL AYLA</h1>
                        <p class="text-xs text-slate-400">Premium Hotel Management</p>
                    </div>
                </div>
            </div>
            <div class="text-left md:text-right">
                <h2 class="text-xl font-bold text-slate-100 uppercase tracking-wider">Invoice</h2>
                <p class="text-xs text-slate-400 mt-1">Code: <span class="font-mono text-teal-400 font-semibold">{{ $booking->booking_code }}</span></p>
                <p class="text-xs text-slate-400">Date: {{ now()->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 py-8 border-b border-slate-800 text-sm">
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Guest Information</h3>
                <p class="font-bold text-slate-200 text-base">{{ $booking->guest->name }}</p>
                <p class="text-slate-400 mt-1">Phone: {{ $booking->guest->phone }}</p>
                <p class="text-slate-400">Email: {{ $booking->guest->email ?? '-' }}</p>
                <p class="text-slate-400">Identity: {{ $booking->guest->identity_number }}</p>
            </div>
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Reservation Details</h3>
                <p class="text-slate-200">Room Number: <strong class="text-teal-400 text-base">{{ $booking->room->room_number }}</strong> ({{ $booking->room->roomType->name }})</p>
                <p class="text-slate-400 mt-1">Check-In: {{ $booking->check_in_date->format('d M Y') }}</p>
                <p class="text-slate-400">Check-Out: {{ $booking->check_out_date->format('d M Y') }}</p>
                <p class="text-slate-400">Nights: {{ $booking->check_in_date->diffInDays($booking->check_out_date) }}</p>
            </div>
        </div>

        <!-- Items Table -->
        <div class="py-8">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Billing Summary</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead>
                        <tr class="border-b border-slate-800 text-slate-400 font-semibold text-xs uppercase tracking-wider">
                            <th class="pb-3">Description</th>
                            <th class="pb-3 text-center">Qty / Days</th>
                            <th class="pb-3 text-right">Unit Price (Rp)</th>
                            <th class="pb-3 text-right">Total (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/40">
                        <!-- Room Charges -->
                        <tr>
                            <td class="py-4 font-medium text-slate-200">
                                {{ $booking->room->roomType->name }} (Room {{ $booking->room->room_number }})
                            </td>
                            <td class="py-4 text-center">
                                {{ $booking->check_in_date->diffInDays($booking->check_out_date) }}
                            </td>
                            <td class="py-4 text-right">
                                {{ number_format($booking->room->roomType->base_price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 text-right font-semibold text-slate-200">
                                {{ number_format($booking->room->roomType->base_price * $booking->check_in_date->diffInDays($booking->check_out_date), 0, ',', '.') }}
                            </td>
                        </tr>

                        <!-- Extra Beds -->
                        @if ($booking->extra_beds > 0)
                            <tr>
                                <td class="py-4 font-medium text-slate-200">
                                    Extra Bed Charge
                                </td>
                                <td class="py-4 text-center">
                                    {{ $booking->extra_beds }} (x{{ $booking->check_in_date->diffInDays($booking->check_out_date) }} nights)
                                </td>
                                <td class="py-4 text-right">
                                    150.000
                                </td>
                                <td class="py-4 text-right font-semibold text-slate-200">
                                    {{ number_format($booking->extra_bed_charge, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif

                        <!-- F&B Orders -->
                        @if ($fbTotal > 0)
                            <tr>
                                <td class="py-4 font-medium text-slate-200">
                                    Food & Beverage Orders
                                    <ul class="text-xs text-slate-400 list-disc list-inside mt-1 space-y-0.5">
                                        @foreach ($booking->foodOrders->where('status', 'delivered') as $order)
                                            @foreach ($order->items as $item)
                                                <li>{{ $item->menu->name }} (x{{ $item->qty }})</li>
                                            @endforeach
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-4 text-center">-</td>
                                <td class="py-4 text-right">-</td>
                                <td class="py-4 text-right font-semibold text-slate-200">
                                    {{ number_format($fbTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif

                        <!-- Laundry Charges -->
                        @if ($laundryTotal > 0)
                            <tr>
                                <td class="py-4 font-medium text-slate-200">
                                    Laundry Services
                                    <ul class="text-xs text-slate-400 list-disc list-inside mt-1 space-y-0.5">
                                        @foreach ($booking->laundryRequests->where('status', 'completed') as $request)
                                            <li>{{ $request->notes ?? 'Laundry service' }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-4 text-center">-</td>
                                <td class="py-4 text-right">-</td>
                                <td class="py-4 text-right font-semibold text-slate-200">
                                    {{ number_format($laundryTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif

                        <!-- Housekeeping Damage Charges -->
                        @if ($damageTotal > 0)
                            <tr>
                                <td class="py-4 font-medium text-rose-400">
                                    HK Damage/Incident Penalty
                                    <ul class="text-xs text-rose-400/70 list-disc list-inside mt-1 space-y-0.5">
                                        @foreach ($booking->inspections->where('status', 'completed')->where('damage_charge', '>', 0) as $inspection)
                                            <li>{{ $inspection->condition_notes }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="py-4 text-center">-</td>
                                <td class="py-4 text-right">-</td>
                                <td class="py-4 text-right font-semibold text-rose-400">
                                    {{ number_format($damageTotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Total Box -->
        <div class="mt-4 border-t border-slate-800 pt-6 flex flex-col items-end gap-2 text-sm text-slate-400">
            <div>Room Charge Subtotal: <span class="font-bold text-slate-200">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span></div>
            @if ($fbTotal + $laundryTotal + $damageTotal > 0)
                <div>Other Incidentals Subtotal: <span class="font-bold text-slate-200">Rp {{ number_format($fbTotal + $laundryTotal + $damageTotal, 0, ',', '.') }}</span></div>
            @endif
            <div class="text-xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-400 mt-2">
                Grand Total: Rp {{ number_format($grandTotal, 0, ',', '.') }}
            </div>
            
            <div class="mt-4 flex flex-wrap gap-2">
                <span class="px-3 py-1 text-xs rounded-full font-bold uppercase tracking-wider {{ $booking->payment->status === 'paid' ? 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/20' : 'bg-amber-500/10 text-amber-400 border border-amber-500/20' }}">
                    Payment Status: {{ $booking->payment->status }} ({{ strtoupper($booking->payment->method) }})
                </span>
                <span class="px-3 py-1 text-xs rounded-full font-bold uppercase tracking-wider bg-slate-800 text-slate-300 border border-slate-700">
                    Deposit: 
                    @if ($booking->deposit_type === 'identity_card')
                        KTP Ditahan ({{ $booking->deposit_status }})
                    @elseif ($booking->deposit_type === 'money')
                        Cash Rp {{ number_format($booking->deposit_amount, 0, ',', '.') }} ({{ $booking->deposit_status }})
                    @else
                        None
                    @endif
                </span>
            </div>
        </div>

        <!-- Footer Note -->
        <div class="text-center text-xs text-slate-500 mt-12 border-t border-slate-800 pt-6">
            Thank you for staying at Hotel AYLA. We hope you had a pleasant experience!
        </div>
    </div>
</body>
</html>
