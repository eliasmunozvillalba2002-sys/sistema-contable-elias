<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo {{ $pago->numero_recibo }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .info-empresa { font-size: 12px; color: #555; }
        .titulo-recibo { font-size: 20px; font-weight: bold; margin-top: 10px; }
        
        .datos-cliente { width: 100%; margin-bottom: 20px; }
        .datos-cliente td { padding: 5px; }
        
        .tabla-items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .tabla-items th { background: #eee; text-align: left; padding: 8px; border-bottom: 1px solid #000; }
        .tabla-items td { padding: 8px; border-bottom: 1px solid #ccc; }
        
        .totales { text-align: right; margin-top: 20px; }
        .total-grande { font-size: 18px; font-weight: bold; }
        
        .footer { margin-top: 50px; text-align: center; font-size: 10px; color: #777; }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="margin:0;">COLEGIO GABRIEL GARCÍA MÁRQUEZ</h2>
        <div class="info-empresa">NIT: 123.456.789-0 | Dirección: Calle Falsa 123 | Tel: 555-5555</div>
        <div class="titulo-recibo">RECIBO DE CAJA N° {{ $pago->numero_recibo }}</div>
    </div>

    <table class="datos-cliente">
        <tr>
            <td><strong>Estudiante:</strong> {{ $pago->estudiante->nombres }} {{ $pago->estudiante->apellidos }}</td>
            <td><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($pago->fecha_pago)->format('d/m/Y h:i A') }}</td>
        </tr>
        <tr>
            <td><strong>Documento:</strong> {{ $pago->estudiante->numero_documento }}</td>
            <td><strong>Atendido por:</strong> {{ $pago->usuario->usuario ?? 'Admin' }}</td>
        </tr>
    </table>

    <table class="tabla-items">
        <thead>
            <tr>
                <th>Concepto</th>
                <th>Periodo</th>
                <th style="text-align:right;">Valor</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pago->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->deuda->tarifa->nombre_concepto }}</td>
                    <td>{{ $detalle->deuda->periodo }}</td>
                    <td style="text-align:right;">${{ number_format($detalle->monto_pagado, 0) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totales">
        <p>Método de Pago: {{ $pago->metodo_pago }}</p>
        <p class="total-grande">TOTAL PAGADO: ${{ number_format($pago->monto_total, 0) }}</p>
    </div>

    <div class="footer">
        <p>Gracias por su pago. Conserve este recibo para cualquier reclamo.</p>
        <p>Sistema Contable Escolar - Generado el {{ date('d/m/Y') }}</p>
    </div>

</body>
</html>