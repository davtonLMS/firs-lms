@extends('layouts.Site')
@section('content')

    <section id="team py-5" class="py-5">
        <div class="container">

            <div class="row">
                <div class="col-sm-8 text-center mx-auto" style="margin: 50px 0">
                    <h1 class="text-dark pt-3 mb-2 text-center font-45 font-weight-bold">The Team</h1>
                    <p class="font-20 text-center px-4">We’re a diverse, close-knit team on an adventure to build something enduring, while learning something new, every day.</p>
                </div>
            </div>

            <div class="row">
                <!-- Team member -->
                @foreach($team as $item)
                    <div class="col-12 col-md-6 col-lg-4">
                    <div class="">
                        <div class="mainflip">
                            <div class="frontside">
                                <div class="card border-0">
                                    <div class="card-body text-center">
                                        <p><img class=" img-fluid" src="{{ showImg($item->image) }}" alt="{{ $item->name }}"></p>
                                        <h4 class="card-title">{{ $item->name }}</h4>
                                        <p class="card-text">{{ $item->link }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                <!-- ./Team member -->
            </div>
        </div>
    </section>
@endsection
