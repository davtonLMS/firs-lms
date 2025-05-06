@extends('layouts.Staff')
@section('content')
<style>
    .nav .nav-item button.active {
        background-color: transparent;
        color: #20A354 !important;
    }

    .nav .nav-item button.active::after {
        content: "";
        border-bottom: 4px solid #20A354;
        width: 100%;
        position: absolute;
        left: 0;
        bottom: -1px;
        border-radius: 5px 5px 0 0;
    }

    .nav-pills .nav-link {
        border: none !important;
    }

    .button-bg {
        background: none;
        border: none;
    }

    .card-bgg {
        background: #20A35433;
    }
</style>
<div id="content">
    <div class="OpenLibrary-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <h1 class="text-center text-white bold mt-5">Your open source library</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="container p-5 mt-3">
        <div class="row">
            <div class="col-md-9">
                <ul class="nav nav-pills mb-3 border-bottom border-2" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link  fw-semibold active position-relative button-bg" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">All</button>
                    </li>
                    @foreach ($categories as $category)
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-semibold position-relative button-bg"
                            id="pills-{{ $category->id }}-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-{{ $category->id }}" type="button"
                            role="tab" aria-controls="pills-{{ $category->id }}" aria-selected="false">
                            {{ $category->name }}
                        </button>
                    </li>
                    @endforeach
                </ul>
            </div>
            <div class="col-md-3">
                <input type="text" name="src" id="" class="searchitems form-control form-control-sm font-13 form-border-default bg-trans" placeholder="Search Resources">
            </div>
        </div>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active mt-2" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                <div class="row">
                    @foreach ($libraries as $lib)
                    <div class="col-md-3 mb-4">
                        <div class="card card-bgg">
                            <div class="image-res-wrapper">
                                <img src="{{ asset($lib->header_path ) }}" class="card-img-top" alt="resource header image">
                            </div>
                            <div class="card-body">
                                <span class="library-round text-green">{{ $lib->category->name ?? 'No Category' }}</span>
                                <h5 class="card-title mt-4">{{ $lib->title }}</h5>
                                <p class="card-text">{{ Str::limit($lib->description, 100) }}</p>
                                <a href="{{ url('sf/library-show/'.$lib->id) }}" class="btn btn-green">Read More</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>

            {{-- Category Tabs --}}
            @foreach ($categories as $category)
                <div class="tab-pane fade mt-2" id="pills-{{ $category->id }}" role="tabpanel" aria-labelledby="pills-{{ $category->id }}-tab">
                    <div class="row">
                        @foreach ($libraries->where('category_id', $category->id) as $lib)
                        <div class="col-md-3 mb-4">
                            <div class="card card-bgg">
                                <div class="image-res-wrapper">
                                    <img src="{{ asset($lib->header_path ) }}" class="card-img-top" alt="resource header image">
                                </div>
                                <div class="card-body">
                                    <span class="library-round text-green">{{ $lib->category->name }}</span>
                                    <h5 class="card-title mt-4">{{ $lib->title }}</h5>
                                    <p class="card-text">{{ Str::limit($lib->description, 100) }}</p>
                                    <a href="{{ url('sf/library-show/'.$lib->id) }}" class="btn btn-green">Read More</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                <h2>Profile</h2>
                <p>Please check our more design @ <a target="_blank" href="https://codepen.io/Gaurav-Rana-the-reactor">Codepen</a></p>
            </div>
            <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                <h2>Contact</h2>
                <p>Please check our more design @ <a target="_blank" href="https://codepen.io/Gaurav-Rana-the-reactor">Codepen</a></p>
            </div>
        </div>
    </div>
</div>

@endsection