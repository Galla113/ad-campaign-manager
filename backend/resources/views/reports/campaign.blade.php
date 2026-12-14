<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <title>Reporte de campaña</title>
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 12px;
      color: #222;
    }

    h1 {
      font-size: 20px;
      margin: 0 0 4px;
    }

    .muted {
      color: #666;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 16px;
    }

    th,
    td {
      border-bottom: 1px solid #ddd;
      padding: 8px 6px;
      text-align: left;
      vertical-align: middle;
    }

    th {
      background: #f3f3f3;
    }

    .right {
      text-align: right;
    }

    .total {
      margin-top: 16px;
      text-align: right;
      font-size: 16px;
      font-weight: bold;
    }

    img {
      width: 110px;
      height: auto;
    }
  </style>
</head>

<body>
  <h1>{{ $campaign->name }}</h1>
  <p class="muted">Cliente: {{ $campaign->client }}</p>
  <p class="muted">
    Del {{ $campaign->start_date->format('d/m/Y') }}
    al {{ $campaign->end_date->format('d/m/Y') }}
    ({{ $campaign->days() }} días)
  </p>

  <table>
    <thead>
      <tr>
        <th>Medio</th>
        <th>Ubicación</th>
        <th>Resolución</th>
        <th>Arte</th>
        <th class="right">Precio diario (USD)</th>
        <th class="right">Días</th>
        <th class="right">Total (USD)</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($campaign->bookings as $booking)
      <tr>
        <td>{{ $booking->screen->name }} ({{ ucfirst($booking->screen->type) }})</td>
        <td>{{ $booking->screen->city }}, {{ $booking->screen->country }}</td>
        <td>{{ $booking->screen->width }}x{{ $booking->screen->height }}</td>
        <td>
          <img src="{{ storage_path('app/public/' . $booking->art_path) }}" alt="Arte">
          <div class="muted">{{ $booking->art_width }}x{{ $booking->art_height }}</div>
        </td>
        <td class="right">{{ number_format($booking->daily_price, 2) }}</td>
        <td class="right">{{ $booking->days }}</td>
        <td class="right">{{ number_format($booking->total_price, 2) }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="7">Esta campaña aún no tiene reservas.</td>
      </tr>
      @endforelse
    </tbody>
  </table>

  <div class="total">
    Total: USD {{ number_format($campaign->bookings->sum('total_price'), 2) }}
  </div>
</body>

</html>