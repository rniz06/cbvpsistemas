<div>
    <h4>Datos del servicio</h4>

    {{-- Formulario --}}
    <x-adminlte-card theme="success" theme-mode="outline">
        <form class="col-md-12 row" wire:submit="grabar">
            {{-- Servicio --}}
            <div class="col-md-2">
                <x-adminlte-select name="servicio_id" label="Servicio:" wire:model.live="servicio_id">
                    <option>Seleccionar...</option>
                    @forelse ($servicios as $servicio)
                        <option value="{{ $servicio->id_servicio ?? 'null' }}">{{ $servicio->servicio ?? 'S/D' }}
                        </option>
                    @empty
                        <option>Sin datos...</option>
                    @endforelse
                </x-adminlte-select>
            </div>

            {{-- Clasificacion --}}
            <div class="col-md-2">
                <x-adminlte-select name="clasificacion_id" label="Clasificación:" wire:model.live="clasificacion_id">
                    <option>-- Seleccionar --</option>
                    @forelse ($clasificaciones as $clasificacion)
                        <option value="{{ $clasificacion->id_servicio_clasificacion ?? 'null' }}">
                            {{ $clasificacion->clasificacion ?? 'S/D' }}</option>
                    @empty
                    @endforelse
                </x-adminlte-select>
            </div>

            {{-- Informaciones --}}
            <x-adminlte-input name="informacion_servicio" label="Informaciones:" placeholder="Informaciones..."
                fgroup-class="col-md-8" oninput="this.value = this.value.toUpperCase()"
                wire:model.blur="informacion_servicio" />

            {{-- Ciudad --}}
            <div class="col-md-3">
                <div class="form-group">
                    <label>Ciudad del Servicio:</label>
                    <div wire:ignore>
                        <select class="form-control @error('ciudad_id') is-invalid @enderror" id="ciudad_id"
                            name="ciudad_id" wire:model.blur="ciudad_id">
                            <option value="">-- Seleccionar --</option>
                            @foreach ($ciudades as $ciudad)
                                <option value="{{ $ciudad->id_ciudad ?? 'null' }}">
                                    {{ $ciudad->ciudad ?? 'S/D' }}</option>
                            @endforeach
                        </select>
                    </div>
                    @error('ciudad_id')
                        <div class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </div>
                    @enderror
                </div>
            </div>

            {{-- Informaciones --}}
            <x-adminlte-input name="calle_referencia" label="Calles/Referencias:" placeholder="Calles/Referencias..."
                fgroup-class="col-md-7" oninput="this.value = this.value.toUpperCase()"
                wire:model.blur="calle_referencia" />

            {{-- Acontecimiento --}}
            @if ($acontecimientos->isNotEmpty())
                <div class="col-md-2">
                    <x-adminlte-select name="acontecimiento_id" label="Acontecimiento:"
                        wire:model.blur="acontecimiento_id">
                        <option>-- Seleccionar --</option>|
                        @foreach ($acontecimientos as $a)
                            <option value="{{ $a->id_acontecimiento ?? 'null' }}">
                                {{ $a->acontecimiento ?? 'S/D' }}</option>
                        @endforeach
                    </x-adminlte-select>
                </div>
            @endif

            {{-- BOTON DE DESPACHO 911 --}}
            <div class="form-group col-md-2 align-self-end">
                <x-adminlte-button :label="$despacho_policia ? 'Cancelar 911' : 'Despachar desde 911'" :theme="$despacho_policia ? 'outline-secondary' : 'outline-warning'" :icon="$despacho_policia ? 'fas fa-times-circle' : 'fas fa-user-check'"
                    wire:click="depacho_por_policia" />
            </div>

            {{-- Botones --}}
            <div class="card-footer">
                <x-adminlte-button type="submit" label="Guardar" theme="success" icon="fas fa-lg fa-save" />
            </div>
        </form>
    </x-adminlte-card>
</div>

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/slimselect.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/slimselect.js') }}"></script>

    <script>
        new SlimSelect({
            select: '#ciudad_id'
        })
    </script>
@endpush
