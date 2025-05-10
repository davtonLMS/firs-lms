@extends('layouts.Staff')
@section('content')
@php
use Carbon\Carbon;
$posted_date = Carbon::parse($library->created_at)->format('d, M Y');
@endphp
<div id="content">
    <div class="OpenLibrary-wrapper2" style="background-image: url('{{ asset($library->header_path) }}'); background-size: cover; background-position: center;">
        <div class="container-fluid">
            <div class="row">
                <!-- <div class="col-12">
                    <h1 class="text-center text-white bold mt-5">Your open source library</h1>
                </div> -->
            </div>
        </div>
    </div>
    <div class="container p-5 mt-2">
        <div class="row">
            <div class="col-md-12">
                <span class="library-round text-green">{{$library->category->name}}</span>
            </div>
            <div class="col-md-12 mt-3">
                <div class="row">
                    <div class="col-md-9">
                        <h1>{{ $library->title }}</h1>
                    </div>
                    <div class="col-md-3">
                        <div class="row">
                            <div class="col-md-6">
                                <form method="POST" action="{{ url('sf/library/like/'.$library->id) }}" class="like-form">
                                    @csrf
                                    <button class="btn  btn-icon px-3 py-2 " onclick="" style="font-size: 12px;">
                                        <img src="{{ asset('staff/img/librarylike.png') }}" alt="Like Image" srcset=""> {{$library->likes}}Likes
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <button class="btn btn-icon px-3 py-2" onclick="" style="font-size: 12px;">
                                    <img src="{{ asset('staff/img/libraryshare.png') }}" alt="Share Image" srcset=""> Share
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
            <div class="col-md-12 border-bottom">
                <div class="row">
                    <div class="col-md-4">
                        <span>By {{ $library->author }}</span> | <span>Posted {{ $posted_date }}</span>
                    </div>

                </div>

            </div>
            <div class="col-md-12 mt-4">
                <div class="contentDivResources" id="contentDivResources" data-resources="{{ $library->resource_path }}">
                    <div class="text-center py-5">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection