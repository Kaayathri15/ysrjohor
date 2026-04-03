@extends('layouts.components.donor.main-layout')

@section('title', 'Event Details')
@section('description', 'View detailed information about this event')

@section('content')
<div class="row g-4">
  <!-- Event Information -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">{{ strip_tags($event->title) }}</h5>
        <div class="d-flex gap-2">
          <a href="{{ route('donor.events.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="icon-base ti tabler-arrow-left me-1"></i>
            Back to Events
          </a>
          @if($event->start_date > now())
            <a href="{{ route('event-details') }}" class="btn btn-primary btn-sm">
              <i class="icon-base ti tabler-calendar-plus me-1"></i>
              Register
            </a>
          @endif
        </div>
      </div>
      <div class="card-body">
        <div class="row g-4 mb-4">
          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-calendar text-primary me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">Start Date</h6>
                <span class="fw-semibold">{{ $event->start_date->format('d/m/Y H:i') }}</span>
              </div>
            </div>
          </div>
          
          @if($event->end_date)
          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-clock text-success me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">End Date</h6>
                <span class="fw-semibold">{{ $event->end_date->format('d/m/Y H:i') }}</span>
              </div>
            </div>
          </div>
          @endif

          @if($event->location)
          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-map-pin text-info me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">Location</h6>
                <span class="fw-semibold">{{ $event->location }}</span>
              </div>
            </div>
          </div>
          @endif

          <div class="col-md-6">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-info-circle text-warning me-3 fs-4"></i>
              <div>
                <h6 class="mb-0">Status</h6>
                @if($event->start_date > now())
                  <span class="badge bg-success fs-6">Upcoming</span>
                @elseif($event->end_date && $event->end_date < now())
                  <span class="badge bg-secondary fs-6">Ended</span>
                @else
                  <span class="badge bg-info fs-6">Ongoing</span>
                @endif
              </div>
            </div>
          </div>
        </div>

        @if($event->start_date > now())
        <div class="alert alert-info mb-4">
          <i class="icon-base ti tabler-clock me-1"></i>
          <strong>Event starts in:</strong> 
          <span id="countdown"></span>
        </div>
        @endif

        <div class="mb-4">
          <h6 class="mb-3">Event Description</h6>
          <div class="text-muted">
            {!! nl2br(e(strip_tags($event->description))) !!}
          </div>
        </div>

        @if($event->registration_required)
        <div class="alert alert-warning">
          <i class="icon-base ti tabler-user-plus me-1"></i>
          <strong>Registration Required:</strong> Please register to attend this event.
        </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Event Details Sidebar -->
  <div class="col-lg-4">
    <!-- Event Actions -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Event Actions</h5>
      </div>
      <div class="card-body">
        @if($event->start_date > now())
          <div class="d-grid gap-2">
            <a href="{{ route('event-details') }}" class="btn btn-primary">
              <i class="icon-base ti tabler-calendar-plus me-1"></i>
              Register for Event
            </a>
            <a href="{{ route('event-grid') }}" class="btn btn-outline-primary">
              <i class="icon-base ti tabler-calendar me-1"></i>
              View All Events
            </a>
          </div>
        @else
          <div class="text-center py-3">
            <i class="icon-base ti tabler-calendar-check text-muted fs-1 mb-3"></i>
            <h6 class="text-muted">Event has ended</h6>
            <p class="text-muted small">This event has already taken place</p>
            <a href="{{ route('donor.events.index') }}" class="btn btn-outline-primary btn-sm">
              <i class="icon-base ti tabler-calendar me-1"></i>
              View Other Events
            </a>
          </div>
        @endif
      </div>
    </div>

    <!-- Event Information -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Event Information</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-calendar text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Start Time</h6>
                <small class="text-muted">{{ $event->start_date->format('d/m/Y H:i') }}</small>
              </div>
            </div>
          </div>

          @if($event->end_date)
          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-clock text-muted me-3"></i>
              <div>
                <h6 class="mb-0">End Time</h6>
                <small class="text-muted">{{ $event->end_date->format('d/m/Y H:i') }}</small>
              </div>
            </div>
          </div>
          @endif

          @if($event->location)
          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-map-pin text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Location</h6>
                <small class="text-muted">{{ $event->location }}</small>
              </div>
            </div>
          </div>
          @endif

          <div class="col-12">
            <div class="d-flex align-items-center">
              <i class="icon-base ti tabler-info-circle text-muted me-3"></i>
              <div>
                <h6 class="mb-0">Event Type</h6>
                <small class="text-muted">{{ ucfirst($event->type ?? 'General Event') }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Related Events -->
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">Other Events</h5>
      </div>
      <div class="card-body">
        <div class="text-center py-3">
          <i class="icon-base ti tabler-calendar text-muted fs-1 mb-3"></i>
          <h6 class="text-muted">Discover More Events</h6>
          <p class="text-muted small">Check out other upcoming events</p>
          <a href="{{ route('event-grid') }}" class="btn btn-outline-primary btn-sm">
            <i class="icon-base ti tabler-calendar me-1"></i>
            Browse Events
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
@if($event->start_date > now())
<script>
// Countdown timer
function updateCountdown() {
  const eventDate = new Date('{{ $event->start_date->toISOString() }}').getTime();
  const now = new Date().getTime();
  const distance = eventDate - now;

  if (distance < 0) {
    document.getElementById('countdown').innerHTML = 'Event has started!';
    return;
  }

  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
  const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((distance % (1000 * 60)) / 1000);

  document.getElementById('countdown').innerHTML = 
    days + 'd ' + hours + 'h ' + minutes + 'm ' + seconds + 's ';
}

// Update countdown every second
setInterval(updateCountdown, 1000);
updateCountdown();
</script>
@endif
@endpush