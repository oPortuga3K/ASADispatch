@extends('admin.app')

@section('title', 'PaxStudio Admin')

@section('content')
<div class="card border-blue-bottom">
    <div class="content">
        <h3 class="mb-3">PaxStudio - Professional Dispatch Module</h3>
        <p>Manage your SimBrief Airframe Weights and configure the module settings here.</p>
        
        <form action="{{ route('asadispatch.admin.settings') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="pilot_id">SimBrief Pilot ID</label>
                        <input type="text" name="pilot_id" class="form-control" value="{{ $simbrief_pilot_id ?? '' }}" placeholder="Enter your SimBrief Pilot ID">
                        <small class="text-muted">Required for fetching API data.</small>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary mb-3">Save Settings</button>
                </div>
            </div>
        </form>

        <hr>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>SimBrief Airframe Weights Database</h4>
            <div>
                <a href="{{ route('asadispatch.admin.fetch') }}" class="btn btn-success">
                    <i class="fas fa-cloud-download-alt"></i> Fetch SimBrief Weights
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped">
                <thead>
                    <tr>
                        <th>Registration</th>
                        <th>ICAO</th>
                        <th>DOW</th>
                        <th>MZFW</th>
                        <th>MTOW</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aircrafts as $ac)
                    <tr>
                        <td>{{ $ac->registration }}</td>
                        <td>{{ $ac->icao }}</td>
                        <td>{{ $ac->dow ? $ac->dow->toUnit('kg').' kg' : 'N/A' }}</td>
                        <td>{{ $ac->zfw ? $ac->zfw->toUnit('kg').' kg' : 'N/A' }}</td>
                        <td>{{ $ac->mtow ? $ac->mtow->toUnit('kg').' kg' : 'N/A' }}</td>
                        <td>
                            @if($ac->zfw && $ac->mtow)
                                <span class="badge bg-success">Complete</span>
                            @else
                                <span class="badge bg-warning">Missing Data</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
