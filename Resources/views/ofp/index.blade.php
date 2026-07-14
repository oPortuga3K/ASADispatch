@extends('app')

@section('title', 'OFP Dashboard - PaxStudio')

@section('content')
<style>
    :root {
        --ofp-bg: #20242a;
        --ofp-card: #282c32;
        --ofp-border: #32363e;
        --ofp-accent: #518ce5;
        --ofp-text: #f5f6f7;
    }

    .ofp-container { padding: 20px; max-width: 1400px; margin: 0 auto; }
    .ofp-header { background: var(--ofp-card) !important; border: 1px solid var(--ofp-border) !important; border-radius: 12px; padding: 25px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; border-left: 6px solid var(--ofp-accent) !important; color: #fff !important; }
    .ofp-header h2 { color: #fff !important; }
    
    .nav-tabs-modern { border-bottom: 2px solid var(--ofp-border) !important; margin-bottom: 25px; gap: 10px; }
    .nav-tabs-modern .nav-link { border: none; color: #8a94a6 !important; font-weight: 600; padding: 12px 25px; border-radius: 8px 8px 0 0; transition: all 0.2s; position: relative; }
    .nav-tabs-modern .nav-link.active { color: var(--ofp-accent) !important; background: var(--ofp-card) !important; }
    .nav-tabs-modern .nav-link.active::after { content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 2px; background: var(--ofp-accent); }

    .quick-stat-card { background: var(--ofp-card) !important; border: 1px solid var(--ofp-border) !important; border-radius: 10px; padding: 15px; text-align: center; height: 100%; }
    .quick-stat-label { font-size: 0.7rem; color: #8a94a6; text-transform: uppercase; font-weight: 700; margin-bottom: 5px; }
    .quick-stat-value { font-size: 1.2rem; font-weight: 800; color: #fff !important; }

    .ofp-text-container { background: #16181d !important; color: #a6accd !important; padding: 30px; border-radius: 8px; font-family: 'Courier New', Courier, monospace; line-height: 1.5; overflow-x: auto; white-space: pre; font-size: 0.9rem; border: 1px solid var(--ofp-border) !important; }
    
    .map-img { border-radius: 8px; border: 1px solid var(--ofp-border) !important; margin-bottom: 20px; transition: transform 0.2s; cursor: zoom-in; }
    .map-img:hover { transform: scale(1.02); }

    .badge-soft { padding: 5px 12px; border-radius: 6px; font-weight: 600; font-size: 0.75rem; }
    .badge-soft-primary { background: rgba(81, 140, 229, 0.15) !important; color: #518ce5 !important; }

    /* Custom layout overrides for cards/tables in OFP */
    .ofp-container .card { background-color: var(--ofp-card) !important; border: 1px solid var(--ofp-border) !important; }
    .ofp-container .card-header { background-color: rgba(255, 255, 255, 0.02) !important; border-bottom: 1px solid var(--ofp-border) !important; color: #fff !important; }
    .ofp-container .card-body { color: var(--ofp-text) !important; }
    .ofp-container .table { background-color: var(--ofp-card) !important; color: var(--ofp-text) !important; }
    .ofp-container .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.02) !important; }
    .ofp-container .table-light { background-color: rgba(255, 255, 255, 0.02) !important; color: #fff !important; }
    .ofp-container .table td { color: var(--ofp-text) !important; border-bottom-color: var(--ofp-border) !important; }
    .ofp-container .table th { color: #fff !important; border-bottom-color: var(--ofp-border) !important; }
    .ofp-container .bg-light { background-color: #20242a !important; color: #fff !important; }
    .ofp-container .text-dark { color: #fff !important; }
    .ofp-container .modal-content { background-color: var(--ofp-card) !important; color: var(--ofp-text) !important; border: 1px solid var(--ofp-border) !important; }
    .ofp-container .modal-header { border-bottom: 1px solid var(--ofp-border) !important; color: #fff !important; }
    .ofp-container .modal-footer { border-top: 1px solid var(--ofp-border) !important; }
    .ofp-container .btn-close { filter: invert(1) !important; }
</style>

<div class="ofp-container">
    {{-- Header Area --}}
    <div class="ofp-header shadow-sm">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge-soft badge-soft-primary">RELEASE #{{ $ofp->params->release ?? '1' }}</span>
                <span class="text-muted small">Generated at {{ date('H:i', (int)$ofp->params->time_generated) }}z</span>
            </div>
            <h2 class="fw-bold mb-0">{{ $ofp->general->icao_airline }}{{ $ofp->general->flight_number }} <span class="text-muted fw-normal mx-2">|</span> {{ $ofp->general->origin }} <i class="fas fa-arrow-right mx-1 small opacity-50"></i> {{ $ofp->general->destination }}</h2>
        </div>
        <div class="text-end">
            <div class="btn-group">
                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editOFPModal">
                    <i class="fas fa-edit me-2"></i> Edit Plan
                </button>
                <a href="{{ route('frontend.simbrief.update_ofp') }}?ofp_id={{ $simbrief->id }}&flight_id={{ $simbrief->flight_id }}&aircraft_id={{ $simbrief->aircraft_id }}&sb_userid={{ $ofp->params->user_id }}&sb_static_id={{ $ofp->params->static_id }}" class="btn btn-outline-secondary">
                    <i class="fas fa-sync me-2"></i> Sync
                </a>
                <a href="{{ route('frontend.pireps.create') }}?sb_id={{ $simbrief->id }}" class="btn btn-success">
                    <i class="fas fa-cloud-upload-alt me-2"></i> File PIREP
                </a>
            </div>
        </div>
    </div>

    {{-- Quick Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-md-2">
            <div class="quick-stat-card">
                <div class="quick-stat-label">Block Time</div>
                <div class="quick-stat-value">{{ sprintf('%02d:%02d', floor((int)$ofp->general->block_time / 3600), ((int)$ofp->general->block_time / 60) % 60) }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="quick-stat-card">
                <div class="quick-stat-label">Air Time</div>
                <div class="quick-stat-value">{{ sprintf('%02d:%02d', floor((int)$ofp->general->air_time / 3600), ((int)$ofp->general->air_time / 60) % 60) }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="quick-stat-card">
                <div class="quick-stat-label">Block Fuel</div>
                <div class="quick-stat-value">{{ number_format((int)$ofp->fuel->plan_ramp) }} <small class="text-muted">kg</small></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="quick-stat-card">
                <div class="quick-stat-label">ZFW</div>
                <div class="quick-stat-value">{{ number_format((int)$ofp->weights->est_zfw) }} <small class="text-muted">kg</small></div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="quick-stat-card">
                <div class="quick-stat-label">Cruise Level</div>
                <div class="quick-stat-value">FL{{ (int)$ofp->general->initial_altitude > 1000 ? (int)$ofp->general->initial_altitude / 100 : $ofp->general->initial_altitude }}</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="quick-stat-card">
                <div class="quick-stat-label">Avg Wind</div>
                <div class="quick-stat-value">{{ $ofp->general->avg_wind_dir }}/{{ $ofp->general->avg_wind_spd }} <small class="text-muted">kt</small></div>
            </div>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <ul class="nav nav-tabs-modern" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="summary-tab" data-bs-toggle="tab" href="#summary" role="tab">Summary</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="weather-tab" data-bs-toggle="tab" href="#weather" role="tab">Weather</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="performance-tab" data-bs-toggle="tab" href="#performance" role="tab">Performance</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="maps-tab" data-bs-toggle="tab" href="#maps" role="tab">Maps & SigWX</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="ofp-tab" data-bs-toggle="tab" href="#ofp-text" role="tab">Briefing Text</a>
        </li>
    </ul>

    {{-- Tabs Content --}}
    <div class="tab-content">
        {{-- Summary Tab --}}
        <div class="tab-pane fade show active" id="summary" role="tabpanel">
            <div class="row">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white fw-bold">Flight Route</div>
                        <div class="card-body">
                            <div class="p-3 bg-light rounded font-monospace text-dark mb-3" style="font-size: 1.1rem; letter-spacing: 1px;">
                                {{ $ofp->general->route }}
                            </div>
                            <div class="row text-center">
                                <div class="col-3">
                                    <div class="small text-muted">Distance</div>
                                    <div class="fw-bold">{{ $ofp->general->route_distance }} nm</div>
                                </div>
                                <div class="col-3">
                                    <div class="small text-muted">Avg ISA</div>
                                    <div class="fw-bold">ISA {{ (int)$ofp->general->avg_temp_dev > 0 ? '+' : '' }}{{ $ofp->general->avg_temp_dev }}</div>
                                </div>
                                <div class="col-3">
                                    <div class="small text-muted">Cost Index</div>
                                    <div class="fw-bold">{{ $ofp->general->costindex }}</div>
                                </div>
                                <div class="col-3">
                                    <div class="small text-muted">Payload</div>
                                    <div class="fw-bold">{{ number_format((int)$ofp->weights->payload) }} kg</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white fw-bold">Flight Steps</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr class="small text-muted">
                                        <th class="ps-4">FIX</th>
                                        <th>FREQ</th>
                                        <th>FL</th>
                                        <th>WIND</th>
                                        <th class="text-end pe-4">ETE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ofp->navlog->fix as $fix)
                                        @if($loop->index < 10) {{-- Show first 10 for summary --}}
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary">{{ $fix->ident }}</td>
                                            <td>{{ $fix->frequency != '0.00' ? $fix->frequency : '-' }}</td>
                                            <td>{{ $fix->altitude_feet / 100 }}</td>
                                            <td>{{ $fix->wind_dir }}/{{ $fix->wind_spd }}</td>
                                            <td class="text-end pe-4">{{ date('H:i', (int)$fix->time_extra) }}</td>
                                        </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white fw-bold text-success">Fuel Requirements</div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Trip Fuel</span>
                                <span class="fw-bold">{{ number_format((int)$ofp->fuel->plan_trip) }} kg</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Contingency</span>
                                <span class="fw-bold">{{ number_format((int)$ofp->fuel->plan_cont) }} kg</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Alternate</span>
                                <span class="fw-bold">{{ number_format((int)$ofp->fuel->plan_altn) }} kg</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Final Reserve</span>
                                <span class="fw-bold">{{ number_format((int)$ofp->fuel->plan_resv) }} kg</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between h5 mb-0">
                                <span class="fw-bold">Minimum Takeoff</span>
                                <span class="fw-bold text-primary">{{ number_format((int)$ofp->fuel->plan_takeoff) }} kg</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Weather Tab --}}
        <div class="tab-pane fade" id="weather" role="tabpanel">
            <div class="row">
                <div class="col-12">
                    <div class="ofp-text-container">
                        <h5 class="text-success fw-bold mb-3"><i class="fas fa-plane-departure me-2"></i> Departure ({{ $ofp->general->origin }})</h5>
                        {{ $ofp->weather->orig_metar ?? 'No METAR available.' }}<br>
                        {{ $ofp->weather->orig_taf ?? 'No TAF available.' }}
                        <hr class="border-secondary opacity-25 my-4">
                        
                        <h5 class="text-primary fw-bold mb-3"><i class="fas fa-plane-arrival me-2"></i> Destination ({{ $ofp->general->destination }})</h5>
                        {{ $ofp->weather->dest_metar ?? 'No METAR available.' }}<br>
                        {{ $ofp->weather->dest_taf ?? 'No TAF available.' }}
                        <hr class="border-secondary opacity-25 my-4">
                        
                        <h5 class="text-warning fw-bold mb-3"><i class="fas fa-map-marker-alt me-2"></i> Alternate ({{ $ofp->general->alternate }})</h5>
                        {{ $ofp->weather->altn_metar ?? 'No METAR available.' }}<br>
                        {{ $ofp->weather->altn_taf ?? 'No TAF available.' }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Performance Tab --}}
        <div class="tab-pane fade" id="performance" role="tabpanel">
            <div class="row text-dark">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white fw-bold">Weight Limits</div>
                        <div class="card-body p-0">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    <tr><td class="ps-4 text-muted">Estimated TOW</td><td class="text-end pe-4 fw-bold">{{ number_format((int)$ofp->weights->est_tow) }} kg</td></tr>
                                    <tr><td class="ps-4 text-muted">Max TOW</td><td class="text-end pe-4 fw-bold text-danger">{{ number_format((int)$ofp->weights->max_tow) }} kg</td></tr>
                                    <tr class="bg-light"><td colspan="2"></td></tr>
                                    <tr><td class="ps-4 text-muted">Estimated ZFW</td><td class="text-end pe-4 fw-bold">{{ number_format((int)$ofp->weights->est_zfw) }} kg</td></tr>
                                    <tr><td class="ps-4 text-muted">Max ZFW</td><td class="text-end pe-4 fw-bold text-danger">{{ number_format((int)$ofp->weights->max_zfw) }} kg</td></tr>
                                    <tr class="bg-light"><td colspan="2"></td></tr>
                                    <tr><td class="ps-4 text-muted">Estimated LDW</td><td class="text-end pe-4 fw-bold">{{ number_format((int)$ofp->weights->est_ldw) }} kg</td></tr>
                                    <tr><td class="ps-4 text-muted">Max LDW</td><td class="text-end pe-4 fw-bold text-danger">{{ number_format((int)$ofp->weights->max_ldw) }} kg</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white fw-bold">Takeoff & Landing Performance</div>
                        <div class="card-body">
                            <h6 class="text-muted text-uppercase small">Departure Runway</h6>
                            <p class="fw-bold h5 text-primary">{{ $ofp->general->plan_rwy }} <small class="text-muted h6">(Elev: {{ $ofp->general->orig_elev }} ft)</small></p>
                            
                            <hr>
                            
                            <h6 class="text-muted text-uppercase small">Arrival Runway</h6>
                            <p class="fw-bold h5 text-primary">{{ $ofp->general->dest_rwy }} <small class="text-muted h6">(Elev: {{ $ofp->general->dest_elev }} ft)</small></p>
                            
                            <hr>
                            
                            <h6 class="text-muted text-uppercase small">Initial Climb</h6>
                            <p class="fw-bold mb-0">Level: FL{{ (int)$ofp->general->initial_altitude > 1000 ? (int)$ofp->general->initial_altitude / 100 : $ofp->general->initial_altitude }} <br> ISA Dev: {{ $ofp->general->avg_temp_dev }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- OFP Text Tab --}}
        <div class="tab-pane fade" id="ofp-text" role="tabpanel">
            <div class="ofp-text-container">
                {{ $ofp->text->plan_html }}
            </div>
        </div>

        {{-- Maps Tab --}}
        <div class="tab-pane fade" id="maps" role="tabpanel">
            <div class="row">
                @foreach($simbrief->images as $image)
                    @if(isset($image['url']) && $image['url'])
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm mb-4 text-dark">
                                <div class="card-header bg-white small fw-bold text-uppercase">{{ $image['name'] ?? 'Map' }}</div>
                                <div class="card-body p-1">
                                    <img src="{{ $image['url'] }}" class="w-100 map-img shadow-sm" alt="map">
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="editOFPModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit SimBrief Flight Plan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <iframe src="https://www.simbrief.com/system/dispatch.php?editflight=last&static_id={{ $ofp->params->static_id }}" style="width: 100%; height: 75vh;" frameborder="0"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="{{ route('frontend.simbrief.update_ofp') }}?ofp_id={{ $simbrief->id }}&flight_id={{ $simbrief->flight_id }}&aircraft_id={{ $simbrief->aircraft_id }}&sb_userid={{ $ofp->params->user_id }}&sb_static_id={{ $ofp->params->static_id }}" class="btn btn-primary">Save and Update</a>
            </div>
        </div>
    </div>
</div>
@endsection
