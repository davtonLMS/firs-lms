@extends('layouts.Site')
@section('content')

    <section class="">
        <div class="container px-5">
            <div class="row">
                <div class="col-lg-6 col-md-8 text-left mr-auto" style="margin: 130px 0 50px">
                    <h1 class="text-dark pt-3 mb-2 text-left font-45 font-weight-bold">The DavtonLearn Blog</h1>
                    <p class="font-20 text-left my-4">Updates and announcements from DavtonLearn! </p>
                    <div class="input-group mb-3">
                      <input type="text" class="form-control" placeholder="Enter Email" aria-label="Recipient's username" aria-describedby="basic-addon2">
                      <div class="input-group-append">
                        <button class="btn btn-primary" type="button">Subscribe</button>
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-grey py-3">
        <div class="container px-2 px-lg-5">

            <nav class="navbar navbar-expand-lg navbar-light bg-light blog">
                <div class="" id="navbarNav">
                    <ul class="d-flex list-unstyled py-0 my-0">
                        <li class="nav-item active">
                            <a class="nav-link text-dark font-weight-bold" href="#">All <span class="sr-only">(current)</span></a>
                        </li>
                        @foreach($category as $cats)
                        <li class="nav-item">
                            <a class="nav-link text-dark font-weight-bold" href="#">{{ $cats->name }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </nav>

            <div class="row">
                <div class="col-sm-12 text-center mx-auto py-3">
                    <div class="card mb-3">
                        @if(is_object($featured))
                            <div class="row no-gutters">
                            <div class="col-md-4">
                                <img src="{{ asset($featured->thumbnail) }}" class="card-img" alt="" style="object-fit: cover;height: 100%">
                            </div>
                            <div class="col-md-8">
                                <div class="card-body text-left">
                                    <p class="card-text d-flex">
                                        <small class="text-muted font-14">{{ $featured->category->name ?? '' }} </small>
                                        <span class="seprator blog"></span>
                                        <small class="text-muted font-14">{{ date('M d, Y', strtotime($featured->created_at)) }} </small>
                                        <span class="seprator blog"></span>
                                        <small class="text-muted font-14"><i class="ion-md-eye mr-1"></i> @if(is_object($featured->views)) {{ $featured->views->count() }} @endif </small>
{{--                                        <span class="seprator blog"></span>--}}
{{--                                        <small class="text-muted font-14"><i class="ion-md-share mr-1"></i> 20 </small>--}}
                                    </p>
                                    <a href="{{ url('blog/'.$featured->slug) }}"><h5 class="card-title font-35">{{ $featured->name }}</h5></a>
                                    <p class="card-text font-16">{!! $featured->excerpt !!}</p>
                                    <a href="{{ url('blog/'.$featured->slug) }}" class="btn btn-outline-primary">Read More</a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach($blogs as $blo)
                    <div class="col-sm-6">
                    <div class="card  mb-3">
                        <img src="{{ showImg($blo->thumbnail) }}" class="card-img-top" alt="">
                        <div class="card-body text-left">
                            <div class="d-flex justify-content-between">
                                <p class="card-text d-flex mb-3">
                                    <small class="text-muted font-14">{{ $blo->category->name }} </small>
                                    <span class="seprator blog"></span>
                                    <small class="text-muted font-14">{{ date('M d, Y', strtotime($blo->created_at)) }} </small>
                                    <span class="seprator blog"></span>
                                    <small class="text-muted font-14">
                                        <i class="ion-md-eye mr-1"></i>
                                        @if(is_object($blo->views)) {{ $blo->views->count() }} @endif
                                    </small>
{{--                                    <span class="seprator blog d-none d-lg-block"></span>--}}
{{--                                    <small class="text-muted font-14 d-none d-lg-block"><i class="ion-md-share mr-1"></i> 20 </small>--}}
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
    </section><!--banner intro-->

@endsection

