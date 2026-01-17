@extends('layouts.plantilla')
@section('titulo', 'Registrar Pagos')
@section('contenido')

<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="mb-0">
                <i class="fas fa-credit-card"></i> Módulo de Pagos
            </h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <h3 class="mb-4">
                <i class="fas fa-receipt"></i> Registrar Pago de Deudas
            </h3>

            @include('components.pagos-nav')

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Errores encontrados:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <div class="row">
        <!-- PANEL DE BÚSQUEDA -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-search"></i> Buscar Estudiante</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('pagos.index') }}" id="formBusqueda">
                        <div class="mb-3">
                            <label for="numero_documento" class="form-label">Cédula o Email:</label>
                            <input 
                                type="text" 
                                class="form-control form-control-lg" 
                                id="numero_documento" 
                                name="numero_documento"
                                placeholder="Ej: 1234567890"
                                value="{{ old('numero_documento', $estudiante?->numero_documento ?? '') }}"
                                autocomplete="off"
                                autofocus
                            >
                            <small class="text-muted">Ingresa la cédula del estudiante</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- PANEL DE ESTUDIANTE Y DEUDAS -->
        <div class="col-md-8">
            @if ($estudiante)
                <!-- INFO ESTUDIANTE -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-user"></i> Información del Estudiante</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <p class="mb-2"><strong>Nombre:</strong> {{ $estudiante->nombres }} {{ $estudiante->apellidos }}</p>
                                <p class="mb-0"><strong>Cédula:</strong> {{ $estudiante->numero_documento }}</p>
                            </div>
                            <div class="col-md-4">
                                <p class="mb-2"><strong>Email:</strong> {{ $estudiante->correo }}</p>
                                <p class="mb-0"><strong>Teléfono:</strong> {{ $estudiante->telefono ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RESUMEN DE ESTADO DE CUENTA -->
                @if ($estadoCuenta)
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-danger text-white shadow-sm">
                                <div class="card-body text-center">
                                    <h6 class="card-text text-white-50 mb-2">Total Deuda</h6>
                                    <h3 class="mb-0">${{ number_format($estadoCuenta['total_deuda'], 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="card bg-warning shadow-sm">
                                        <div class="card-body text-center">
                                            <h6 class="card-text mb-2">Pendientes</h6>
                                            <h4 class="mb-0">{{ $estadoCuenta['deudas_pendientes'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-success text-white shadow-sm">
                                        <div class="card-body text-center">
                                            <h6 class="card-text mb-2">Pagadas</h6>
                                            <h4 class="mb-0">{{ $estadoCuenta['deudas_pagadas'] }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- FORMULARIO DE PAGO -->
                @if ($deudas->count() > 0)
                    <form method="POST" action="{{ route('pagos.store') }}" id="formPago">
                        @csrf

                        <input type="hidden" name="estudiante_id" value="{{ $estudiante->id }}">

                        <div class="card shadow-sm">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0"><i class="fas fa-list"></i> Deudas Pendientes</h5>
                            </div>
                            <div class="card-body">
                                <!-- TABLA DE DEUDAS -->
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm mb-0" id="tablaDeus">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="50">
                                                    <input type="checkbox" id="checkTodos" class="form-check-input" title="Seleccionar todas">
                                                </th>
                                                <th>Concepto</th>
                                                <th>Período</th>
                                                <th class="text-end">Monto Original</th>
                                                <th class="text-end">Saldo Pendiente</th>
                                                <th>Vencimiento</th>
                                                <th class="text-end">Monto a Pagar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($deudas as $deuda)
                                                <tr class="fila-deuda" data-deuda-id="{{ $deuda->id }}" data-saldo="{{ $deuda->saldo_pendiente }}">
                                                    <td>
                                                        <input 
                                                            type="checkbox" 
                                                            class="form-check-input checkbox-deuda"
                                                            name="deudas_seleccionadas[]"
                                                            value="{{ $deuda->id }}:{{ $deuda->saldo_pendiente }}"
                                                        >
                                                    </td>
                                                    <td>
                                                        <strong>{{ $deuda->tarifa?->nombre ?? 'N/A' }}</strong>
                                                        @if ($deuda->estaVencida())
                                                            <span class="badge bg-danger ms-1">Vencida</span>
                                                        @elseif ($deuda->estado === 'Pagado Parcial')
                                                            <span class="badge bg-warning ms-1">Parcial</span>
                                                        @endif
                                                    </td>
                                                    <td><small>{{ $deuda->periodo }}</small></td>
                                                    <td class="text-end">
                                                        <strong>${{ number_format($deuda->monto_a_pagar, 2) }}</strong>
                                                    </td>
                                                    <td class="text-end">
                                                        <strong class="text-danger">${{ number_format($deuda->saldo_pendiente, 2) }}</strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            {{ round($deuda->obtenerPorcentajePagado(), 1) }}% pagado
                                                        </small>
                                                    </td>
                                                    <td>
                                                        <small>{{ is_string($deuda->fecha_vencimiento) ? \Carbon\Carbon::parse($deuda->fecha_vencimiento)->format('d/m/Y') : $deuda->fecha_vencimiento->format('d/m/Y') }}</small>
                                                        @if ($deuda->estaVencida())
                                                            <br><small class="text-danger fw-bold">
                                                                Vencida hace {{ abs($deuda->obtenerDiasAlVencimiento()) }} días
                                                            </small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <input 
                                                            type="number" 
                                                            class="form-control form-control-sm monto-input text-end fw-bold"
                                                            step="0.01"
                                                            min="0.01"
                                                            max="{{ $deuda->saldo_pendiente }}"
                                                            placeholder="0.00"
                                                            data-deuda-id="{{ $deuda->id }}"
                                                            data-saldo-maximo="{{ $deuda->saldo_pendiente }}"
                                                        >
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- RESUMEN CALCULADO -->
                                <hr class="my-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="alert alert-light border">
                                            <h6 class="mb-3">📊 Resumen del Pago</h6>
                                            <p class="mb-2">
                                                <span class="text-muted">Deudas seleccionadas:</span> 
                                                <strong id="cantidadDeudas" class="text-primary">0</strong>
                                            </p>
                                            <p class="mb-0">
                                                <span class="text-muted">Subtotal:</span> 
                                                <strong id="montoSubtotal" class="h5 text-success">$0.00</strong>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="descuento_total" class="form-label">💰 Descuento Total:</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input 
                                                    type="number" 
                                                    class="form-control form-control-lg fw-bold" 
                                                    id="descuento_total"
                                                    name="descuento_total"
                                                    step="0.01"
                                                    min="0"
                                                    value="0"
                                                    placeholder="0.00"
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- MONTO TOTAL A PAGAR (DESTACADO) -->
                                <div class="alert alert-success py-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">💵 Monto Total a Pagar:</h6>
                                        <h3 class="mb-0" id="montoTotal" style="color: #28a745;">$0.00</h3>
                                    </div>
                                </div>

                                <!-- INFORMACIÓN ADICIONAL -->
                                <hr>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="metodo_pago" class="form-label"><strong>Método de Pago:</strong></label>
                                            <select class="form-select form-select-lg" id="metodo_pago" name="metodo_pago" required>
                                                <option value="Efectivo">💵 Efectivo</option>
                                                <option value="Transferencia">🏦 Transferencia Bancaria</option>
                                                <option value="Tarjeta">💳 Tarjeta de Crédito/Débito</option>
                                                <option value="Cheque">📋 Cheque</option>
                                                <option value="En Línea">🌐 Pago en Línea</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="referencia_externa" class="form-label"><strong>Referencia:</strong></label>
                                            <input 
                                                type="text" 
                                                class="form-control form-control-lg" 
                                                id="referencia_externa"
                                                name="referencia_externa"
                                                placeholder="Ej: Transferencia #123456"
                                            >
                                            <small class="text-muted">Cheque, Transferencia o Referencia</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="observaciones" class="form-label"><strong>Observaciones:</strong></label>
                                    <textarea 
                                        class="form-control" 
                                        id="observaciones"
                                        name="observaciones"
                                        rows="2"
                                        placeholder="Notas adicionales del pago"
                                    ></textarea>
                                </div>

                                <!-- BOTONES -->
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                    <button type="submit" class="btn btn-success btn-lg" id="btnProcesar">
                                        <i class="fas fa-check-circle"></i> Procesar Pago
                                    </button>
                                    <button type="reset" class="btn btn-outline-secondary btn-lg">
                                        <i class="fas fa-undo"></i> Limpiar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- INPUT OCULTO PARA MONTO TOTAL -->
                        <input type="hidden" name="monto_total_pagar" id="monto_total_pagar" value="0">
                    </form>
                @else
                    <div class="alert alert-success mt-4">
                        <i class="fas fa-check-circle"></i> 
                        <strong>¡Excelente!</strong> Este estudiante no tiene deudas pendientes.
                    </div>
                @endif
            @else
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-search" style="font-size: 3rem; color: #ccc;"></i>
                        <p class="mt-3 text-muted">
                            Ingresa la cédula del estudiante para buscar sus deudas
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('.checkbox-deuda');
    const montoInputs = document.querySelectorAll('.monto-input');
    const checkTodos = document.getElementById('checkTodos');
    const formPago = document.getElementById('formPago');
    const descuentoInput = document.getElementById('descuento_total');
    const btnProcesar = document.getElementById('btnProcesar');

    // Función para actualizar resumen
    function actualizarResumen() {
        let montoSubtotal = 0;
        let cantidadDeudas = 0;

        checkboxes.forEach((checkbox, index) => {
            if (checkbox.checked) {
                const montoInput = montoInputs[index];
                const monto = parseFloat(montoInput.value) || 0;
                if (monto > 0) {
                    montoSubtotal += monto;
                    cantidadDeudas++;
                }
            }
        });

        const descuento = parseFloat(descuentoInput.value) || 0;
        const montoTotal = Math.max(0, montoSubtotal - descuento);

        document.getElementById('cantidadDeudas').textContent = cantidadDeudas;
        document.getElementById('montoSubtotal').textContent = '$' + formatoMoneda(montoSubtotal);
        document.getElementById('montoTotal').textContent = '$' + formatoMoneda(montoTotal);
        document.getElementById('monto_total_pagar').value = montoTotal.toFixed(2);

        // Deshabilitar botón si no hay deudas
        if (btnProcesar) {
            btnProcesar.disabled = cantidadDeudas === 0;
        }
    }

    function formatoMoneda(valor) {
        return new Intl.NumberFormat('es-CO', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(valor);
    }

    // Eventos de checkboxes
    checkboxes.forEach((checkbox, index) => {
        checkbox.addEventListener('change', function () {
            const montoInput = montoInputs[index];
            if (this.checked && !montoInput.value) {
                const maxSaldo = parseFloat(montoInput.getAttribute('data-saldo-maximo'));
                montoInput.value = maxSaldo.toFixed(2);
            } else if (!this.checked) {
                montoInput.value = '';
            }
            actualizarResumen();
        });
    });

    // Eventos de monto input
    montoInputs.forEach((input, index) => {
        input.addEventListener('input', function () {
            const monto = parseFloat(this.value) || 0;
            const maxSaldo = parseFloat(this.getAttribute('data-saldo-maximo'));
            const checkbox = checkboxes[index];

            if (monto > maxSaldo) {
                this.value = maxSaldo.toFixed(2);
            }

            if (monto > 0 && !checkbox.checked) {
                checkbox.checked = true;
            } else if (monto === 0 && checkbox.checked) {
                checkbox.checked = false;
            }

            actualizarResumen();
        });
    });

    // Check todos
    if (checkTodos) {
        checkTodos.addEventListener('change', function () {
            checkboxes.forEach((checkbox, index) => {
                checkbox.checked = this.checked;
                const montoInput = montoInputs[index];
                if (this.checked) {
                    const maxSaldo = parseFloat(montoInput.getAttribute('data-saldo-maximo'));
                    montoInput.value = maxSaldo.toFixed(2);
                } else {
                    montoInput.value = '';
                }
            });
            actualizarResumen();
        });
    }

    // Descuento
    if (descuentoInput) {
        descuentoInput.addEventListener('input', actualizarResumen);
    }

    // Validar al enviar
    if (formPago) {
        formPago.addEventListener('submit', function (e) {
            const cantidadDeudas = parseInt(document.getElementById('cantidadDeudas').textContent);
            const montoTotal = parseFloat(document.getElementById('monto_total_pagar').value);

            if (cantidadDeudas === 0) {
                e.preventDefault();
                alert('⚠️ Debe seleccionar al menos una deuda para pagar');
            } else if (montoTotal <= 0) {
                e.preventDefault();
                alert('⚠️ El monto a pagar debe ser mayor a 0');
            }
        });
    }

    // Inicializar
    actualizarResumen();
});
</script>

<style>
.fila-deuda {
    transition: background-color 0.2s;
}

.fila-deuda:hover {
    background-color: #f9f9f9;
}

.form-control-sm {
    font-weight: bold;
    text-align: right;
}

.badge {
    margin-left: 5px;
    font-size: 0.8rem;
}

.card-header {
    font-weight: 500;
}

#btnProcesar:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
@endsection