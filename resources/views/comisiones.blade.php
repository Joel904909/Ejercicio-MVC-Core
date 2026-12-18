<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Comisiones | Pulso</title>
<link rel="stylesheet" href="/pulso.css">
</head>
<body>
@php
    $usd = fn ($n) => '$'.number_format($n / 100, 2);
    $cantidad = $filas->sum(fn ($fila) => $fila['detalle']->count());
@endphp
<header><nav><strong><i>↗</i> Pulso</strong><span>Ingeniería Web &nbsp; / &nbsp; Joel Chico</span></nav></header>
<main>
<small>REPORTE DE VENTAS &nbsp; / &nbsp; USD</small>
<h1>Comisiones por vendedor</h1>
<form method="get" action="{{ route('comisiones', [], false) }}">
    <label>Desde<input required type="date" name="inicio" value="{{ old('inicio', $inicio) }}"></label>
    <label>Hasta<input required type="date" name="fin" value="{{ old('fin', $fin) }}"></label>
    <button>Calcular comisiones</button><a href="/">Ver todo</a>
</form>
@if ($errors->any())
    <p role="alert">{{ $errors->first() }} Los resultados corresponden al último período válido.</p>
@endif
<section>
    <article>Ventas totales<b>{{ $usd($filas->sum('total')) }}</b></article>
    <article>Operaciones<b>{{ $cantidad }}</b></article>
    <article class="accent">Comisiones a pagar<b>{{ $usd($filas->sum('comision')) }}</b></article>
</section>
<div class="layout">
<div class="card">
<h2>Equipo de ventas</h2>
@if (!$cantidad)<p>Sin ventas en este período. <a href="/">Ver datos de noviembre de 2026</a></p>@endif
@foreach ($filas as $fila)
<details>
<summary>
    <span class="avatar">{{ substr($fila['persona']->nombre, 0, 1) }}</span>
    <span>{{ $fila['persona']->nombre }}<em>{{ $fila['persona']->email }}</em></span>
    <span><em>Ventas</em>{{ $usd($fila['total']) }}</span>
    <span><em>Comisión</em>{{ $usd($fila['comision']) }}</span>
</summary>
<table>
<thead><tr><th>Fecha</th><th>Venta</th><th>Tasa</th><th>Comisión</th></tr></thead>
<tbody>
@forelse ($fila['detalle'] as $linea)
<tr>
    <td>{{ $linea['venta']->fecha }}</td><td>{{ $usd($linea['venta']->centavos) }}</td>
    <td>{{ $linea['tasa'] }}%</td><td>{{ $usd($linea['pago']) }}</td>
</tr>
@empty
<tr><td colspan="4">Sin operaciones</td></tr>
@endforelse
</tbody></table>
</details>
@endforeach
</div>
<aside class="card">
<h2>Reglas de comisión</h2>
@foreach ($reglas as $regla)
<div class="rule">Desde {{ $usd($regla->desde) }} <strong>{{ $regla->porcentaje }}%</strong></div>
@endforeach
<p>Cada venta usa la tasa del umbral más alto que alcanza. Abre el nombre de un vendedor para ver el cálculo.</p>
</aside>
</div>
<footer>UDLA &nbsp; · &nbsp; Ejercicio MVC en Laravel &nbsp; · &nbsp; Datos de ejemplo</footer>
</main></body></html>
