<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        @foreach($sliders as $key => $slide)
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $key }}"
                    class="{{ $loop->first ? 'active' : '' }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"
                    aria-label="Slide {{ $key+1 }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($sliders as $key => $slide)
            <div class="carousel-item {{ $loop->first ? 'active' : '' }} hero-slide"
                 style="background-image: url('{{ asset('sliders/' . $slide->image) }}')">
                <div class="slide-content">
                    <h2>{{ $slide->title }}</h2>
                    @if($slide->subtitle)
                        <p class="d-none d-md-block">{{ $slide->subtitle }}</p>
                    @endif
                    @if($slide->button_text)
                        <a href="{{ $slide->button_link ?? '#' }}" class="btn btn-light">{{ $slide->button_text }}</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
