@extends('app')

@section('title', 'Loadsheet Studio - PaxStudio')

@section('content')
<style>
    :root {
        --pax-bg: #20242a;
        --pax-card: #282c32;
        --pax-border: #32363e;
        --pax-text: #f5f6f7;
        --pax-muted: #8a94a6;
        --pax-accent: #518ce5;
        --pax-input: #20242a;
    }

    body { background-color: var(--pax-bg) !important; color: var(--pax-text) !important; }
    .content-wrapper { background-color: var(--pax-bg) !important; }

    .pax-container { padding: 20px; max-width: 1600px; margin: 0 auto; font-family: 'Inter', sans-serif; }
    .pax-card { background: var(--pax-card); border: 1px solid var(--pax-border); border-radius: 8px; margin-bottom: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .pax-card-header { padding: 15px 20px; border-bottom: 1px solid var(--pax-border); font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-size: 0.75rem; color: var(--pax-muted); background: rgba(255, 255, 255, 0.02); border-radius: 8px 8px 0 0; }
    .pax-card-body { padding: 20px; }

    /* Stat Grid */
    .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 20px; }
    .stat-item { background: #20242a; padding: 12px; border-radius: 6px; border: 1px solid var(--pax-border); }
    .stat-label { font-size: 0.65rem; color: var(--pax-muted); text-transform: uppercase; margin-bottom: 4px; font-weight: 600; }
    .stat-value { font-size: 1.1rem; font-weight: 700; color: var(--pax-text); }

    /* Flight Header */
    .flight-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px; padding: 20px; background: var(--pax-card); border-radius: 10px; border: 1px solid var(--pax-border); border-left: 5px solid var(--pax-accent) !important; }
    .airline-info { display: flex; align-items: center; }
    .airline-info .fw-bold { color: #fff !important; }
    .airline-logo { height: 40px; margin-right: 20px; filter: none; }
    .route-display { text-align: center; flex-grow: 1; display: flex; align-items: center; justify-content: center; gap: 40px; }
    .route-display .airport-box .code { font-size: 2rem; font-weight: 800; line-height: 1; color: #fff !important; }
    .airport-box .name { font-size: 0.75rem; color: var(--pax-muted) !important; }
    .text-end .fw-bold { color: #fff !important; }

    /* Sliders */
    .form-range::-webkit-slider-runnable-track { background: var(--pax-input); border-radius: 10px; height: 8px; }
    .form-range::-webkit-slider-thumb { background: var(--pax-accent); border: 0; box-shadow: 0 0 10px rgba(81, 140, 229, 0.5); width: 18px; height: 18px; margin-top: -5px; }

    .preset-btn { border: 1px solid var(--pax-border); background: var(--pax-input); color: var(--pax-muted); font-size: 0.75rem; padding: 6px 15px; }
    .preset-btn.active { background: var(--pax-accent); color: #fff; border-color: var(--pax-accent); }

    .progress-pax { background: var(--pax-input); height: 12px; border-radius: 6px; overflow: hidden; margin-top: 5px; }
    .progress-pax-bar { height: 100%; background: var(--pax-accent); transition: width 0.3s ease; box-shadow: 0 0 15px rgba(81, 140, 229, 0.3); }

    .btn-generate { background: var(--pax-accent); border: 0; padding: 15px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; width: 100%; border-radius: 6px; margin-top: 20px; transition: all 0.2s; color: #fff; }
    .btn-generate:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(81, 140, 229, 0.4); background: #3b7ad6; }

    .badge-pax { background: var(--pax-accent); color: #fff; font-size: 0.7rem; padding: 4px 8px; border-radius: 4px; }
    
    .text-accent { color: var(--pax-accent); }
    .small-caps { font-variant: small-caps; letter-spacing: 0.5px; }
</style>

<div class="pax-container">
    <div class="row">
        {{-- Left Column: Flight & Aircraft Data --}}
        <div class="col-xl-6">
            {{-- Flight Header --}}
            <div class="flight-header shadow-sm">
                <div class="airline-info">
                    @if($bid->flight->airline->logo)
                        <img src="{{ $bid->flight->airline->logo }}" class="airline-logo" alt="logo">
                    @endif
                    <div>
                        <div class="small-caps text-muted">Airline</div>
                        <div class="fw-bold h5 mb-0">{{ $bid->flight->airline->name }}</div>
                    </div>
                </div>
                <div class="route-display">
                    <div class="airport-box text-end">
                        <div class="code">{{ $bid->flight->dpt_airport_id }}</div>
                        <div class="name">{{ $bid->flight->dpt_airport->name }}</div>
                    </div>
                    <div class="text-accent h3 mb-0"><i class="fas fa-long-arrow-alt-right"></i></div>
                    <div class="airport-box text-start">
                        <div class="code">{{ $bid->flight->arr_airport_id }}</div>
                        <div class="name">{{ $bid->flight->arr_airport->name }}</div>
                    </div>
                </div>
                <div class="text-end">
                    <div class="small-caps text-muted">Flight No</div>
                    <div class="fw-bold h5 mb-0">{{ $bid->flight->airline->code }}{{ $bid->flight->flight_number }}</div>
                </div>
            </div>

            {{-- Aircraft Specs --}}
            <div class="pax-card">
                <div class="pax-card-header">Aircraft Specifications</div>
                <div class="pax-card-body">
                    <div class="mb-4">
                        <label class="stat-label">Active Airframe</label>
                        <form action="{{ route('paxstudio.updateAircraft') }}" method="POST" id="aircraft-selector-form">
                            @csrf
                            <input type="hidden" name="bid_id" value="{{ $bid->id }}">
                            <select name="aircraft_id" class="form-select bg-dark border-secondary text-light shadow-none" onchange="this.form.submit()">
                                @forelse($available_aircraft as $ac)
                                    <option value="{{ $ac->id }}" {{ $bid->aircraft_id == $ac->id ? 'selected' : '' }}>
                                        {{ $ac->registration }} - {{ $ac->name }} ({{ $ac->icao }})
                                    </option>
                                @empty
                                    <option>No aircraft available</option>
                                @endforelse
                            </select>
                        </form>
                    </div>

                    <div class="stat-grid">
                        <div class="stat-item">
                            <div class="stat-label">DOW (Basic)</div>
                            <div class="stat-value"><span id="dow-val">{{ number_format($spec->dow) }}</span> <small class="text-muted">kg</small></div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">MAX ZFW</div>
                            <div class="stat-value"><span id="mzfw-val">{{ number_format($spec->mzfw) }}</span> <small class="text-muted">kg</small></div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">MAX TOW</div>
                            <div class="stat-value"><span id="mtow-val">{{ number_format($spec->mtow) }}</span> <small class="text-muted">kg</small></div>
                        </div>
                    </div>

                    <div class="stat-grid">
                        <div class="stat-item">
                            <div class="stat-label">MAX PAX</div>
                            <div class="stat-value text-accent">{{ number_format($max_pax) }}</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">MAX CARGO</div>
                            <div class="stat-value text-accent">{{ number_format($max_cargo) }} <small class="text-muted">kg</small></div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">ROUTE LF</div>
                            <div class="stat-value text-accent" id="load-factor">0%</div>
                        </div>
                    </div>

                    @if($spec->mtow == 0)
                        <div class="alert alert-danger bg-transparent border-danger text-danger py-2 small mb-0 mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i> Weights missing for this aircraft. Please configure in Admin.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Extra Flight Info --}}
            <div class="pax-card">
                <div class="pax-card-header">Technical Details</div>
                <div class="pax-card-body p-0">
                    <table class="table table-dark table-borderless mb-0 small">
                        <tbody>
                            <tr>
                                <td class="text-muted ps-4 py-3">SUBFLEET</td>
                                <td class="text-end pe-4 py-3 fw-bold">{{ $bid->flight->subfleets->first()->name ?? 'N/A' }}</td>
                            </tr>
                            <tr style="background: rgba(255,255,255,0.02);">
                                <td class="text-muted ps-4 py-3">FIN / HEX / SELCAL</td>
                                <td class="text-end pe-4 py-3 fw-bold">{{ $bid->aircraft->fin ?? '-' }} / {{ $bid->aircraft->hex_code ?? '-' }} / {{ $bid->aircraft->selcal ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted ps-4 py-3">PLANNED SECTOR</td>
                                <td class="text-end pe-4 py-3 fw-bold">{{ $bid->flight->dpt_airport_id }} <i class="fas fa-caret-right mx-2 opacity-50"></i> {{ $bid->flight->arr_airport_id }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right Column: Load Configuration --}}
        <div class="col-xl-6">
            <div class="pax-card">
                <div class="pax-card-header d-flex justify-content-between align-items-center">
                    <span>Load Configuration</span>
                    <div class="btn-group">
                        <button class="btn preset-btn" onclick="setPreset(0)">Light</button>
                        <button class="btn preset-btn" onclick="setPreset(0.4)">Medium</button>
                        <button class="btn preset-btn active" onclick="setPreset(0.75)">Standard</button>
                        <button class="btn preset-btn" onclick="setPreset(1.0)">Full</button>
                    </div>
                </div>
                <div class="pax-card-body">
                    <form id="sbapiform" action="{{ route('paxstudio.generate') }}" method="POST">
                        @csrf
                        <input type="hidden" name="bid_id" value="{{ $bid->id }}">
                        
                        {{-- SimBrief API Hidden Fields --}}
                        <input type="hidden" name="type" value="{{ $bid->aircraft->icao ?? ($bid->flight->subfleets->first()->icao ?? 'A320') }}">
                        <input type="hidden" name="orig" value="{{ $bid->flight->dpt_airport_id }}">
                        <input type="hidden" name="dest" value="{{ $bid->flight->arr_airport_id }}">
                        <input type="hidden" name="airline" value="{{ $bid->flight->airline->icao ?? ($bid->flight->airline->code ?? 'ZZZ') }}">
                        <input type="hidden" name="fltnum" value="{{ preg_replace('/[^0-9]/', '', $bid->flight->ident) }}">
                        <input type="hidden" name="reg" value="{{ $bid->aircraft->registration ?? '' }}">
                        <input type="hidden" name="units" value="KGS">
                        <input type="hidden" name="planformat" value="dal">
                        <input type="hidden" name="action" value="newflight">
                        
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 fw-bold">PASSENGERS</h6>
                                <span class="badge-pax"><span id="total-pax">0</span> pax</span>
                            </div>
                            
                            @forelse($fares as $fare)
                                @if($fare->type == 0 && $fare->pivot->capacity >= 1)
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between small mb-1">
                                            <span class="text-muted">{{ $fare->name }} <small>(max {{ $fare->pivot->capacity }})</small></span>
                                            <span class="fw-bold" id="pax-{{ $fare->id }}-val">0 pax</span>
                                        </div>
                                        <input type="range" class="form-range pax-slider" 
                                               id="pax-{{ $fare->id }}" 
                                               data-fare-id="{{ $fare->id }}"
                                               min="0" max="{{ $fare->pivot->capacity }}" value="0"
                                               oninput="calculateWeights()">
                                    </div>
                                @endif
                            @empty
                                <div class="text-muted small">No PAX fares configured or capacities are zero.</div>
                            @endforelse
                        </div>

                        <hr class="border-secondary opacity-25">

                        {{-- Estimated Fuel Input for MTOW Limit --}}
                        <div class="mb-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">Est. Block Fuel <small>(used for MTOW cargo limit)</small></span>
                                <span class="fw-bold" id="est-fuel-val">5000 kg</span>
                            </div>
                            <input type="range" class="form-range" id="est-fuel" min="0" max="50000" step="500" value="5000" oninput="calculateWeights()">
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 fw-bold">CARGO</h6>
                                <span class="badge-pax bg-info text-dark"><span id="total-cargo">0</span> kg</span>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Freight & Mail (Smart Limit: <span id="cargo-limit">0</span> kg)</span>
                                    <span class="fw-bold" id="cargo-val">0 kg</span>
                                </div>
                                <input type="range" class="form-range cargo-slider" 
                                       id="cargo-main" 
                                       min="0" max="{{ $max_cargo }}" value="0"
                                       oninput="calculateWeights()">
                            </div>
                        </div>

                        <div class="p-3 rounded mb-4" style="background: rgba(0,0,0,0.2); border: 1px solid var(--pax-border);">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="stat-label">PAX Weight</div>
                                    <div class="fw-bold" id="pax-weight-total">0 kg</div>
                                </div>
                                <div class="col-4 border-start border-end border-secondary border-opacity-25">
                                    <div class="stat-label">Bag Weight</div>
                                    <div class="fw-bold" id="bag-weight-total">0 kg</div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-label">Payload</div>
                                    <div class="fw-bold text-accent h5 mb-0" id="payload-total">0 kg</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted small-caps">Zero Fuel Weight (ZFW)</span>
                                <span class="fw-bold" id="zfw-status">0 kg</span>
                            </div>
                            <div class="progress-pax">
                                <div id="zfw-bar" class="progress-pax-bar" style="width: 0%"></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted small-caps">Takeoff Weight (TOW)</span>
                                <span class="fw-bold" id="tow-status">0 kg</span>
                            </div>
                            <div class="progress-pax">
                                <div id="tow-bar" class="progress-pax-bar" style="width: 0%; background: #e67e22;"></div>
                            </div>
                        </div>

                        {{-- Final Values for Form --}}
                        <input type="hidden" name="pax" id="final-pax" value="0">
                        <input type="hidden" name="cargo" id="final-cargo" value="0">

                        <button type="button" class="btn btn-generate" onclick="paxstudioSubmit()">
                            <i class="fas fa-paper-plane me-2"></i> Generate SimBrief Flight Plan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Waiting Modal --}}
    <div class="modal fade" id="waitingModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg text-dark">
                <div class="modal-body text-center p-5">
                    <div class="spinner-border text-primary mb-4" role="status" style="width: 3rem; height: 3rem;"></div>
                    <h4 class="fw-bold">Awaiting SimBrief...</h4>
                    <p class="text-muted">Please generate your flight plan in the new SimBrief tab. <br> PaxStudio will automatically detect when it's ready.</p>
                    <div class="progress mt-3" style="height: 10px;">
                        <div id="polling-progress" class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
                    </div>
                </div>
            </div>
    </div>
</div>

<script src="{{ public_asset('/assets/global/js/simbrief.apiv1.js') }}"></script>

<script>
    const DOW = {{ $spec->dow }};
    const MZFW = {{ $spec->mzfw }};
    const MTOW = {{ $spec->mtow }};
    const PAX_WGT = {{ $spec->paxwgt }};
    const BAG_WGT = {{ $spec->bagwgt }};
    const MAX_PAX = {{ $max_pax }};

    function calculateWeights() {
        let totalPax = 0;
        document.querySelectorAll('.pax-slider').forEach(slider => {
            let val = parseInt(slider.value);
            totalPax += val;
            document.getElementById(`pax-${slider.dataset.fareId}-val`).innerText = val + ' pax';
        });

        document.getElementById('total-pax').innerText = totalPax;
        document.getElementById('final-pax').value = totalPax;

        let paxWeight = totalPax * PAX_WGT;
        let bagWeight = totalPax * BAG_WGT;
        
        let estFuel = parseInt(document.getElementById('est-fuel').value);
        document.getElementById('est-fuel-val').innerText = estFuel.toLocaleString() + ' kg';

        let cargoVal = parseInt(document.getElementById('cargo-main').value);
        
        // Smart Cargo Engine: min(MZFW Limit, MTOW Limit)
        let mzfwLimit = Math.max(0, MZFW - (DOW + paxWeight + bagWeight));
        let mtowLimit = Math.max(0, MTOW - (DOW + paxWeight + bagWeight + estFuel));
        
        let smartCargoLimit = Math.min(mzfwLimit, mtowLimit);
        
        if(MZFW == 0 || MTOW == 0) {
            smartCargoLimit = {{ $max_cargo }}; // Fallback to fare
        }
        
        if(cargoVal > smartCargoLimit) {
            cargoVal = Math.round(smartCargoLimit);
            document.getElementById('cargo-main').value = cargoVal;
        }

        document.getElementById('cargo-limit').innerText = Math.round(smartCargoLimit).toLocaleString();
        document.getElementById('cargo-main').max = Math.round(smartCargoLimit);

        document.getElementById('cargo-val').innerText = cargoVal + ' kg';
        document.getElementById('total-cargo').innerText = cargoVal;
        document.getElementById('final-cargo').value = cargoVal;

        let payload = paxWeight + bagWeight + cargoVal;
        let zfw = DOW + payload;
        let tow = zfw + estFuel;

        // UI Updates
        document.getElementById('pax-weight-total').innerText = paxWeight.toLocaleString() + ' kg';
        document.getElementById('bag-weight-total').innerText = bagWeight.toLocaleString() + ' kg';
        document.getElementById('payload-total').innerText = payload.toLocaleString() + ' kg';
        document.getElementById('zfw-status').innerText = zfw.toLocaleString() + ' kg';
        document.getElementById('tow-status').innerText = tow.toLocaleString() + ' kg';
        document.getElementById('load-factor').innerText = Math.round((totalPax / MAX_PAX) * 100) + '%';

        // Progress Bars
        if (MZFW > 0) {
            let zfwPct = (zfw / MZFW) * 100;
            document.getElementById('zfw-bar').style.width = Math.min(zfwPct, 100) + '%';
            document.getElementById('zfw-bar').style.background = zfwPct > 100 ? '#e74c3c' : 'var(--pax-accent)';
        }
        if (MTOW > 0) {
            let towPct = (tow / MTOW) * 100;
            document.getElementById('tow-bar').style.width = Math.min(towPct, 100) + '%';
            document.getElementById('tow-bar').style.background = towPct > 100 ? '#e74c3c' : '#e67e22';
        }
    }

    function setPreset(factor) {
        document.querySelectorAll('.pax-slider').forEach(slider => {
            slider.value = Math.round(slider.max * factor);
        });
        document.querySelectorAll('.preset-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
        calculateWeights();
    }

    function paxstudioSubmit() {
        // Use the official SimBrief API submit function
        // Arguments: flight_id, aircraft_id, output_page (where to go after success)
        simbriefsubmit(
            '{{ $bid->flight_id }}', 
            '{{ $bid->aircraft_id }}', 
            '{{ url(route('paxstudio.ofp', [''])) }}'
        );
    }

    // Initialize
    window.onload = () => {
        setPreset(0.75);
    };
</script>
@endsection
