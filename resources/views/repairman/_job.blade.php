    @php
        $badge = ['Pending' => 'pending', 'In Progress' => 'progress', 'Completed' => 'completed', 'Cancelled' => 'cancelled'][$repair->status] ?? 'pending';
    @endphp

<div class="job-card">
        <div class="job-top">
            <div style="display:flex;gap:14px;align-items:flex-start;">
                <span class="job-rank">{{ $rank }}</span>
            <div>
                <h3 class="job-title">{{ $repair->code }}. {{ $repair->brand }} {{ $repair->model }} <span style="color:#a3a3a3;font-weight:400;">({{ $repair->device_type }})</span></h3>
                <p class="job-meta">
                    Customer: {{ $repair->customer?->first_name }} {{ $repair->customer?->last_name }}
                    &middot; Received {{ \Illuminate\Support\Carbon::parse($repair->date_received)->format('M d, Y') }}
                </p>
            </div>
            </div>
            <span class="badge {{ $badge }}">{{ $repair->status }}</span>
        </div>

        <div class="job-info">
            @if ($repair->service_type)
                <div><span>Service</span><p>{{ $repair->service_type }}</p></div>
            @endif
            <div><span>Problem</span><p>{{ $repair->problem_description }}</p></div>
            @if ($repair->parts_eta)
                <div><span>Waiting for replacement part</span><p>Estimated arrival {{ $repair->partsEtaText() }}</p></div>
            @endif
        </div>

        <form class="status-form" method="POST" action="{{ route('repairman.status', $repair->id) }}">
            @csrf
            @method('PUT')

            <select name="status" required>
                @foreach (['Pending', 'In Progress', 'Completed', 'Cancelled'] as $s)
                    <option value="{{ $s }}" {{ $repair->status == $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>

            @php $today = now()->timezone(config('app.timezone'))->format('Y-m-d'); @endphp
            <div class="eta-field">
                <span>Waiting for replacement part &middot; estimated arrival (from - to)</span>
                <div class="eta-range">
                    <input type="date" name="parts_eta" value="{{ $repair->parts_eta?->format('Y-m-d') }}" min="{{ $today }}" title="First possible arrival date">
                    <em>to</em>
                    <input type="date" name="parts_eta_end" value="{{ $repair->parts_eta_end?->format('Y-m-d') }}" min="{{ $today }}" title="Last possible arrival date (optional)">
                </div>
            </div>

            <button type="submit">Update Status</button>
        </form>

        <div class="mat">
            <h4>Materials used</h4>

            @if ($repair->status === 'Completed' && $repair->parts->isEmpty())
                <p class="mat-note">No materials were used.</p>
            @endif

            @if ($repair->parts->isNotEmpty())
                <table>
                    <thead>
                        <tr><th>Material</th><th>Brand</th><th class="r">Qty</th><th class="r">Price</th><th class="r">Total</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($repair->parts as $part)
                            <tr>
                                <td>{{ $part->part_name }}</td>
                                <td>{{ $part->brand ?: '—' }}</td>
                                <td class="r">{{ $part->quantity }}</td>
                                <td class="r">₱{{ number_format($part->unit_price, 2) }}</td>
                                <td class="r">₱{{ number_format($part->quantity * $part->unit_price, 2) }}</td>
                                <td class="r">
                                    @if ($part->added_by === Auth::id() && $repair->status !== 'Completed')
                                        <form method="POST" action="{{ route('repairman.materials.remove', [$repair->id, $part->id]) }}" onsubmit="return confirm('Remove this material?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="mat-del">Remove</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="4" class="r"><strong>Materials total</strong></td>
                            <td class="r"><strong>₱{{ number_format($repair->parts->sum(fn ($p) => $p->quantity * $p->unit_price), 2) }}</strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            @endif

            @if ($repair->status !== 'Completed')
            <form class="mat-form" method="POST" action="{{ route('repairman.materials.add', $repair->id) }}">
                @csrf
                <input type="text" name="part_name" placeholder="Material, e.g. 8GB RAM" required maxlength="255" style="flex:1;min-width:160px;">
                <input type="text" name="brand" placeholder="Brand, e.g. Kingston" required maxlength="255" style="width:150px;">
                <input type="number" name="quantity" value="1" min="1" required style="width:80px;" title="Quantity">
                <input type="number" name="unit_price" step="0.01" min="0" placeholder="Price (₱)" required style="width:120px;">
                <button type="submit">+ Add Material</button>
            </form>
            @endif
        </div>

        @if ($repair->status === 'Completed' || $repair->services->isNotEmpty())
        <div class="mat">
            <h4>Service fee</h4>

            @if ($repair->services->isNotEmpty())
                <table>
                    <thead>
                        <tr><th>Service</th><th class="r">Fee</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($repair->services as $service)
                            <tr>
                                <td>{{ $service->service_name }}</td>
                                <td class="r">₱{{ number_format($service->cost, 2) }}</td>
                                <td class="r">
                                    @if ($service->added_by === Auth::id())
                                        <form method="POST" action="{{ route('repairman.labor.remove', [$repair->id, $service->id]) }}" onsubmit="return confirm('Remove this service fee?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="mat-del">Remove</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td class="r"><strong>Service fee total</strong></td>
                            <td class="r"><strong>₱{{ number_format($repair->services->sum('cost'), 2) }}</strong></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            @endif

            @if ($repair->status === 'Completed' && $repair->services->isEmpty())
            <form class="mat-form" method="POST" action="{{ route('repairman.labor.add', $repair->id) }}">
                @csrf
                <input type="number" name="cost" step="0.01" min="0" placeholder="Service fee amount (₱)" required style="width:220px;">
                <button type="submit">+ Add Service Fee</button>
            </form>
            @endif
        </div>
        @endif

        @php
            $materialsTotal = $repair->parts->sum(fn ($p) => $p->quantity * $p->unit_price);
            $feeTotal = $repair->services->sum('cost');
        @endphp
        <div class="job-total">
            <span>Materials ₱{{ number_format($materialsTotal, 2) }}@if ($repair->status === 'Completed' || $repair->services->isNotEmpty()) + Service fee ₱{{ number_format($feeTotal, 2) }}@endif</span>
            <span>Total <strong>₱{{ number_format($materialsTotal + $feeTotal, 2) }}</strong></span>
        </div>
</div>
