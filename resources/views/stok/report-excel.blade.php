<table border="1">
    <thead>
        <tr>
            <th rowspan="2" style="background:#111827;color:#ffffff;font-weight:bold;">NO</th>
            <th rowspan="2" style="background:#111827;color:#ffffff;font-weight:bold;">NAMA BARANG</th>
            <th colspan="{{ max($dates->count(), 1) }}" style="background:#111827;color:#ffffff;font-weight:bold;">TANGGAL ({{ strtoupper($startOfMonth->translatedFormat('F Y')) }})</th>
        </tr>
        <tr>
            @forelse($dates as $date)
                <th style="background:#1f2937;color:#ffffff;font-weight:bold;">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</th>
            @empty
                <th>-</th>
            @endforelse
        </tr>
    </thead>
    <tbody>
        @foreach($ingredients as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td><b>{{ $item->name }}</b></td>
                @forelse($dates as $date)
                    @php
                        $cell = $matrix[$item->id][$date] ?? null;
                        $bg = '#ffffff';
                        if ($cell && $cell->status === 'habis') $bg = '#fee2e2';
                        elseif ($cell && $cell->status === 'perlu_belanja') $bg = '#fef3c7';
                    @endphp
                    <td align="center" style="background:{{ $bg }};">{{ $cell ? $cell->qty_text : '' }}</td>
                @empty
                    <td></td>
                @endforelse
            </tr>
        @endforeach
    </tbody>
</table>