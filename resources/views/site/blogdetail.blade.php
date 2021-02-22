@extends('layouts.Site')
@section('content')
    <section class="py-5 bg-grey">
        <div class="container px-5">
            <div class="row">
                <div class="col-sm-12 text-center mx-auto" style="margin: 80px 0 30px">
                    <h1 class="text-dark pt-3 mb-2 text-center font-45 font-weight-bold">{{ $blog->name }}</h1>
                    <p class="card-text d-flex justify-content-center">
                        <small class="text-muted font-18">{{ $blog->category->name }} </small>
                        <span class="seprator blog"></span>
                        <small class="text-muted font-18">{{ date('M d, Y', strtotime($blog->created_at)) }} </small>
                        <span class="seprator blog"></span>
                        <small class="text-muted font-18"><i class="ion-md-eye mr-1"></i>
                            @if(is_object($blog->views)) {{ $blog->views->count() }} @endif
                        </small>
{{--                        <span class="seprator blog"></span>--}}
{{--                        <small class="text-muted font-18"><i class="ion-md-share mr-1"></i> 20 </small>--}}
                    </p>

                    <img src="{{ showImg($blog->thumbnail) }}" class="card-img w-100" alt="Tobi Obasa">
                </div>
            </div>

            <div class="row">
                <div class="col-sm-12 font-20 mx-auto">
                    {!! $blog->content !!}
                </div>
            </div>

            <div class="row py-4">
                @if(is_object($videos))
                    @foreach($videos as $vid)
                        <div class="col-sm-4 font-20 mx-auto">
                            <a href="#" class="d-block video-btn vid js-video-button con" data-video-id="{{ $vid->youtube_id }}" data-fancybox="gallery" data-caption="Make">
                                <img src="{{ 'http://img.youtube.com/vi/'. $vid->youtube_id .'/mqdefault.jpg' }}" class="img-fluid mt-2 comm-img" />
                                <div class="middle">
                                    <div class="text"><i class="ion-ios-play font-35"></i></div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @endif
            </div>


            <div id="comments-container" class="mb-5"></div>

            <div class="row">

                @if(count($allblogs) > 0)
                <h1 class="text-dark pt-3 mb-2 text-left font-35 w-100 mx-3">More amazing articles for you</h1>
                @endif

                @foreach($allblogs as $blo)
                <div class="col-sm-6">
                    <div class="card  mb-3">
                        <img src="{{ showImg($blo->thumbnail) }}" class="card-img-top" alt="">
                        <div class="card-body text-left">
                            <div class="d-flex justify-content-between">
                                <p class="card-text d-flex mb-3">
                                    <small class="text-muted font-14">{{ $blo->category->name }}</small>
                                    <span class="seprator blog"></span>
                                    <small class="text-muted font-14">{{ date('M d, Y', strtotime($blo->created_at)) }} </small>
                                    <span class="seprator blog"></span>
                                    <small class="text-muted font-14">
                                        <i class="ion-md-eye mr-1"></i>
                                        @if(is_object($blo->views)) {{ $blo->views->count() }} @endif
                                    </small>
                                </p>
                            </div>
                            <a href="{{ url('blog/'.$blo->slug) }}"><h5 class="card-title font-25">{{ $blo->name }}</h5></a>
                            <p class="card-text font-16">{!! $blo->excerpt !!}</p>
                            <a href="{{ url('blog/'.$blo->slug) }}" class="btn btn-outline-primary">Read More</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
