@extends('layouts.design')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Services Usage Report</h1>
    <a href="{{ route('services.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Services
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Service Performance Overview</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Service Name</th>
                        <th>Type</th>
                        <th>Price</th>
                        <th>Usage Count</th>
                        <th>Total Revenue</th>
                        <th>Average per Use</th>
                        <th>Status</th>
                        <th>Performance</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    @php
                        $revenue = $service->total_revenue ?? 0;
                        $usage = $service->usage_count ?? 0;
                        $average = $usage > 0 ? $revenue / $usage : 0;
                    @endphp
                    <tr>
                        <td>
                            <strong>{{ $service->name }}</strong>
                            @if($service->description)
                            <br>
                            <small class="text-muted">{{ Str::limit($service->description, 50) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $service->type == 'food' ? 'primary' : ($service->type == 'spa' ? 'success' : ($service->type == 'laundry' ? 'warning' : ($service->type == 'transport' ? 'info' : 'secondary'))) }}">
                                {{ $serviceTypes[$service->type] ?? 'Other' }}
                            </span>
                        </td>
                        <td>${{ number_format($service->price, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $usage > 0 ? 'info' : 'secondary' }}">
                                {{ $usage }} times
                            </span>
                        </td>
                        <td>
                            <span class="fw-bold text-success">${{ number_format($revenue, 2) }}</span>
                        </td>
                        <td>${{ number_format($average, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $service->is_available ? 'success' : 'danger' }}">
                                {{ $service->is_available ? 'Available' : 'Unavailable' }}
                            </span>
                        </td>
                        <td>
                            @if($usage > 10)
                            <span class="badge bg-success">High</span>
                            @elseif($usage > 5)
                            <span class="badge bg-warning">Medium</span>
                            @elseif($usage > 0)
                            <span class="badge bg-info">Low</span>
                            @else
                            <span class="badge bg-secondary">No Usage</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-secondary">
                    <tr>
                        <th colspan="3">Totals</th>
                        <th>{{ $services->sum('usage_count') }}</th>
                        <th>₹{{ number_format($services->sum('total_revenue'), 2) }}</th>
                        <th></th>
                        <th colspan="2"></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $services->count() }}</h4>
                        <p>Total Services</p>
                    </div>
                    <i class="fas fa-concierge-bell fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $services->where('is_available', true)->count() }}</h4>
                        <p>Available Services</p>
                    </div>
                    <i class="fas fa-check-circle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $services->sum('usage_count') }}</h4>
                        <p>Total Usage</p>
                    </div>
                    <i class="fas fa-chart-line fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>₹{{ number_format($services->sum('total_revenue'), 2) }}</h4>
                        <p>Total Revenue</p>
                    </div>
                    <i class="fas fa-dollar-sign fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection