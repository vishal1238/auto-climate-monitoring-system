@extends('layouts.main')
@section('title', 'Alerts')
@section('page-title', 'System Alerts')

@section('content')
    <div class="glass-card p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0 fw-bold">Alerts</h4>
                <small class="text-muted">Automatic warnings created from sensor thresholds.</small>
            </div>
            <span class="badge text-bg-warning rounded-pill">{{ $alerts->total() }} Total</span>
        </div>

        <div class="d-grid gap-2">
            @forelse($alerts as $alert)
                <div class="bg-white border rounded-4 p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-warning"></i>
                            <span class="fw-semibold">{{ $alert->message }}</span>
                        </div>
                        <small class="text-muted">{{ $alert->created_at }}</small>
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-5">No alerts generated yet.</div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $alerts->links() }}
        </div>
    </div>
@endsection
