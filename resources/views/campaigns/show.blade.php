@extends('layouts.app')

@section('title', $campaign->name . ' - Foundations Digital Platform')
@section('description', $campaign->short_description)

@section('content')
<!--Start Page Header-->
<section class="page-header">
    <div class="page-header__bg" style="background-image: url({{ asset('assets/images/backgrounds/page-header-bg.jpg') }})">
    </div>
    <div class="shape1 float-bob-x"><img src="{{ asset('assets/images/shapes/page-header-shape1.png') }}" alt=""></div>
    <div class="shape2"><img src="{{ asset('assets/images/shapes/page-header-shape2.png') }}" alt=""></div>
    <div class="container">
        <div class="page-header__inner">
            <h2 class="wow fadeInDown" data-wow-duration="1500ms">Campaign Details</h2>
            <ul class="thm-breadcrumb wow fadeInUp" data-wow-duration="1500ms">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>/</li>
                <li><a href="{{ route('campaigns.index') }}">Campaigns</a></li>
                <li>/</li>
                <li>{{ $campaign->name }}</li>
            </ul>
        </div>
    </div>
</section>
<!--End Page Header-->

<!--Start Campaign Details -->
<section class="donations-details">
    <div class="container">
        <div class="row">
            <!--Start Campaign Details Content-->
            <div class="col-xl-8">
                <div class="donations-details__content">
                    <!--Start Cause One Single-->
                    <div class="cause-one__single">
                        <div class="cause-one__single-inner">
                            <div class="cause-one__single-img">
                                @if($campaign->featured_image)
                                    <img src="{{ asset('storage/' . $campaign->featured_image) }}" alt="{{ $campaign->name }}">
                                @else
                                    <img src="{{ asset('assets/images/resources/donations-details-img1.jpg') }}" alt="{{ $campaign->name }}">
                                @endif
                                <div class="overlay-text">
                                    <p>{{ ucfirst($campaign->campaign_type) }}</p>
                                </div>
                            </div>
                            <div class="cause-one__single-content">
                                <h3><a href="#">{{ $campaign->name }}</a></h3>
                                <p>{{ $campaign->short_description }}</p>
                                <div class="cause-one__single-bottom" style="display:flex; justify-content:center">
                                    <div class="cause-one__single-bottom-pattern"
                                        style="background-image: url({{ asset('assets/images/pattern/cause-v1-single-bottom-pattern2.jpg') }});">
                                    </div>
                                    

                                    <div class="btn-box" style="margin:0 auto">
                                        <a href="{{ route('donate-now') }}?campaign={{ $campaign->slug }}" class="thm-btn">Donate Now <span
                                                class="icon-diagonal-arrow1"></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End Cause One Single-->

                    @if(!empty($campaign->description) && trim(strip_tags($campaign->description)) !== '')
                    <div class="donations-details__content-text1">
                        <h3>About This Campaign</h3>
                        <div>{!! $campaign->description !!}</div>
                    </div>
                    @endif


                    @if((!empty($campaign->summary) && trim(strip_tags($campaign->summary)) !== '') || (!empty($campaign->impact_description) && trim(strip_tags($campaign->impact_description)) !== ''))
                    <div class="donations-details__content-text2">
                        <h4>Summary</h4>
                        <div>{!! nl2br(e($campaign->summary ?? $campaign->impact_description)) !!}</div>
                    </div>
                    @endif

                    @if(!empty($campaign->challenge) && trim(strip_tags($campaign->challenge)) !== '')
                    <div class="donations-details__content-text3">
                        <h4>Challenge</h4>
                        <p>{!! nl2br(e($campaign->challenge)) !!}</p>
                    </div>
                    @endif

                    @if($campaign->challenge_image || ($campaign->challenge_bullets && is_array($campaign->challenge_bullets) && count(array_filter($campaign->challenge_bullets))) || (!empty($campaign->challenge_extra_text) && trim(strip_tags($campaign->challenge_extra_text)) !== ''))
                    <div class="donations-details__content-text4">
                        <div class="row">
                            @if($campaign->challenge_image)
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="donations-details__content-text4-img">
                                    <img src="{{ asset('storage/' . $campaign->challenge_image) }}" alt="Challenge image">
                                </div>
                            </div>
                            @endif

                            @if($campaign->challenge_bullets && is_array($campaign->challenge_bullets) && count(array_filter($campaign->challenge_bullets)))
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="donations-details__content-text4-text">
                                    <ul>
                                        @foreach($campaign->challenge_bullets as $bullet)
                                            @if(!empty(trim($bullet)))
                                            <li>
                                                <p><i class="icon-checked"></i> {{ $bullet }}</p>
                                            </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                            @endif
                        </div>
                        @if(!empty($campaign->challenge_extra_text) && trim(strip_tags($campaign->challenge_extra_text)) !== '')
                        <div class="donations-details__content-text4-text2">
                            <p>{!! nl2br(e($campaign->challenge_extra_text)) !!}</p>
                        </div>
                        @endif
                    </div>
                    @endif


                    

                    
                </div>
            </div>
            <!--End Campaign Details Content-->

            <!--Start Sidebar-->
            <div class="col-xl-4">
                <div class="sidebar">
                    

                    

                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__latest-posts">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="title-box">
                            <h3>Other Campaigns</h3>
                        </div>
                        @if(isset($latestPosts) && $latestPosts->count())
                            <div class="sidebar__latest-posts-inner">
                                <ul class="sidebar__latest-posts-list">
                                    @foreach($latestPosts as $post)
                                    <li>
                                        <div class="img-box">
                                            @if(!empty($post->featured_image))
                                                <img src="{{ asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}">
                                            @else
                                                <img src="{{ asset('assets/images/resources/sidebar-img2.jpg') }}" alt="{{ $post->title }}">
                                            @endif
                                        </div>
                                        <div class="content-box">
                                            <h4><a href="{{ route('blog-details') }}">{{ \Illuminate\Support\Str::limit($post->title, 60) }}</a></h4>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        @elseif(isset($latestCampaigns) && $latestCampaigns->count())
                            <div class="sidebar__latest-posts-inner">
                                <ul class="sidebar__latest-posts-list">
                                    @foreach($latestCampaigns as $c)
                                    <li>
                                        <div class="img-box">
                                            @if(!empty($c->featured_image))
                                                <img src="{{ asset('storage/' . $c->featured_image) }}" alt="{{ $c->name }}">
                                            @else
                                                <img src="{{ asset('assets/images/resources/sidebar-img2.jpg') }}" alt="{{ $c->name }}">
                                            @endif
                                        </div>
                                        <div class="content-box">
                                            <h4><a href="{{ route('campaigns.show', $c->slug) }}">{{ \Illuminate\Support\Str::limit($c->name, 60) }}</a></h4>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                    <!--End Sidebar Single-->

                    <!--Start Sidebar Single-->
                    <div class="sidebar__single sidebar__share">
                        <div class="sidebar__single-pattern"
                            style="background-image: url({{ asset('assets/images/pattern/sidebar-pattern.jpg') }});"></div>
                        <div class="title-box">
                            <h3>Share Campaign</h3>
                        </div>
                        <div class="sidebar__share-inner">
                            <div class="sidebar__share-list">
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" aria-label="Share on Facebook">
                                    <span class="icon-facebook-app-symbol"></span>
                                </a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($campaign->name) }}" target="_blank" aria-label="Share on Twitter">
                                    <span class="icon-twitter"></span>
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(request()->url()) }}" target="_blank" aria-label="Share on LinkedIn">
                                    <span class="icon-instagram"></span>
                                </a>
                                <a href="mailto:?subject={{ urlencode($campaign->name) }}&body={{ urlencode('Check out this campaign: ' . request()->url()) }}" aria-label="Share via email">
                                    <span class="icon-youtube"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <!--End Sidebar Single-->
                </div>
            </div>
            <!--End Sidebar-->
        </div>
    </div>
</section>
<!--End Campaign Details -->
 
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Comment form submission (namespaced, prevent duplicate bindings)
    $('.comment-one__form').off('submit.comment').on('submit.comment', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation();
        
        var form = $(this);
        var submitBtn = form.find('button[type="submit"]');
        var formData = new FormData(this);
        
        // Disable submit button to prevent double submission
        if (submitBtn.data('submitting') === true) {
            return; // Already submitting
        }
        submitBtn.data('submitting', true).prop('disabled', true).text('Posting...');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('.result').html('<div class="alert alert-success">' + response.message + '</div>');
                form[0].reset();
                
                // Re-enable submit button
                submitBtn.data('submitting', false).prop('disabled', false).html('Submit Comment <span class="icon-diagonal-arrow1"></span>');
                
                // Reload the page to show the new comment
                setTimeout(function() {
                    location.reload();
                }, 2000);
            },
            error: function(xhr) {
                var message = 'There was an error submitting your comment. Please try again.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    // Build validation error list
                    var errors = xhr.responseJSON.errors;
                    var list = '<ul style="margin:0; padding-left:18px">';
                    Object.keys(errors).forEach(function(key) { list += '<li>' + errors[key][0] + '</li>'; });
                    list += '</ul>';
                    message = 'Please fix the following and try again:' + list;
                }
                $('.result').html('<div class="alert alert-danger">' + message + '</div>');
                // Re-enable submit button on error
                submitBtn.data('submitting', false).prop('disabled', false).html('Submit Comment <span class="icon-diagonal-arrow1"></span>');
            }
        });
    });
});
</script>
@endpush
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.reply-toggle').forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.preventDefault();
      var id = this.getAttribute('data-comment-id');
      var form = document.getElementById('reply-form-' + id);
      if(form){ form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none'; }
    });
  });
});
</script>
@endpush
