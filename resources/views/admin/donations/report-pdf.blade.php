<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Donations Report</title>
  <style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #333; }
    .header { text-align: center; margin-bottom: 10px; }
    .header h2 { margin: 0 0 4px 0; }
    .meta { text-align: center; font-size: 11px; color: #555; margin-bottom: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ddd; padding: 6px 8px; }
    th { background: #f3f4f6; text-align: left; }
    .right { text-align: right; }
  </style>
  </head>
<body>
  <div class="header">
    <h2>Donations Report</h2>
  </div>
  <div class="meta">
    @if($dateFrom || $dateTo)
      Date Range: {{ $dateFrom ?? 'Start' }} — {{ $dateTo ?? 'Today' }} | 
    @endif
    Generated: {{ now()->format('Y-m-d H:i') }}
  </div>

  <table>
    <thead>
      <tr>
        <th>Receipt #</th>
        <th>Date</th>
        <th>Donor</th>
        <th>Email</th>
        <th>Campaign</th>
        <th class="right">Amount (RM)</th>
        <th>Method</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      @forelse($donations as $d)
      <tr>
        <td>{{ $d->receipt_number }}</td>
        <td>{{ ($d->processed_at ?? $d->created_at)->format('Y-m-d H:i') }}</td>
        <td>{{ $d->donor ? ($d->donor->first_name . ' ' . $d->donor->last_name) : 'Anonymous' }}</td>
        <td>{{ $d->donor->email ?? 'N/A' }}</td>
        <td>{{ $d->campaign->name ?? 'N/A' }}</td>
        <td class="right">{{ number_format($d->amount, 2) }}</td>
        <td>{{ ucfirst($d->payment_method) }}</td>
        <td>{{ ucfirst($d->status) }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="8" style="text-align:center;">No records for selected period</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</body>
</html>

