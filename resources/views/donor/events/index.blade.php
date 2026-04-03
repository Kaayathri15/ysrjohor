@extends('layouts.components.donor.main-layout')

@section('title', 'Events')
@section('description', 'View upcoming and past events')

@section('content')
<div class="row g-4">
  <!-- Upcoming Events -->
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div class="card-title mb-0">
          <h5 class="mb-1">Upcoming Events</h5>
          <p class="card-subtitle">Events you might be interested in</p>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('event-grid') }}" class="btn btn-outline-primary">
            <i class="icon-base ti tabler-calendar me-1"></i>
            View All Events
          </a>
        </div>
      </div>
      <div class="card-body">
        @if($upcoming_events->count() > 0)
          <div class="row g-4">
            @foreach($upcoming_events as $event)
            <div class="col-lg-6">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex align-items-start mb-3">
                    <div class="avatar avatar-lg me-3">
                      <span class="avatar-initial rounded bg-label-primary">
                        <i class="icon-base ti tabler-calendar"></i>
                      </span>
                    </div>
                    <div class="flex-grow-1">
                      <h6 class="mb-1">{{ strip_tags($event->title) }}</h6>
                      <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($event->description), 100) }}</p>
                      <div class="d-flex align-items-center gap-3">
                        <small class="text-muted">
                          <i class="icon-base ti tabler-clock me-1"></i>
                          {{ $event->start_date->format('d/m/Y H:i') }}
                        </small>
                        @if($event->location)
                        <small class="text-muted">
                          <i class="icon-base ti tabler-map-pin me-1"></i>
                          {{ $event->location }}
                        </small>
                        @endif
                      </div>
                    </div>
                  </div>

                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      @if($event->end_date)
                        <small class="text-muted">
                          Ends: {{ $event->end_date->format('d/m/Y H:i') }}
                        </small>
                      @endif
                    </div>
                    <div class="d-flex gap-2">
                      <a href="{{ route('donor.events.show', $event) }}" class="btn btn-outline-primary btn-sm">
                        <i class="icon-base ti tabler-eye me-1"></i>
                        View Details
                      </a>
                      <a href="{{ route('event-details') }}" class="btn btn-primary btn-sm">
                        <i class="icon-base ti tabler-external-link me-1"></i>
                        Register
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>

          <!-- Pagination -->
          <div class="d-flex justify-content-center mt-4">
            {{ $upcoming_events->links() }}
          </div>
        @else
          <div class="text-center py-5">
            <i class="icon-base ti tabler-calendar text-muted fs-1 mb-3"></i>
            <h5 class="text-muted">No upcoming events</h5>
            <p class="text-muted">Check back later for new events!</p>
            <a href="{{ route('event-grid') }}" class="btn btn-primary">
              <i class="icon-base ti tabler-calendar me-1"></i>
              Browse All Events
            </a>
          </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Past Events -->
  @if($past_events->count() > 0)
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Recent Past Events</h5>
        <p class="card-subtitle">Events that have already taken place</p>
      </div>
      <div class="card-body">
        <div class="row g-3">
          @foreach($past_events as $event)
          <div class="col-lg-4 col-md-6">
            <div class="card">
              <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                  <div class="avatar avatar-sm me-3">
                    <span class="avatar-initial rounded bg-label-secondary">
                      <i class="icon-base ti tabler-calendar"></i>
                    </span>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="mb-1">{{ strip_tags($event->title) }}</h6>
                    <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit(strip_tags($event->description), 80) }}</p>
                    <small class="text-muted">
                      <i class="icon-base ti tabler-clock me-1"></i>
                      {{ $event->start_date->format('d/m/Y') }}
                    </small>
                  </div>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="badge bg-secondary">Past Event</span>
                  <a href="{{ route('donor.events.show', $event) }}" class="btn btn-sm btn-outline-primary">
                    <i class="icon-base ti tabler-eye me-1"></i>
                    View Details
                  </a>
                </div>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  @endif
</div>
@endsection


