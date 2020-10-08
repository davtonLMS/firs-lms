@extends('layouts.Admin')
@section('content')


    <div id="content">
        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>


        <div class="row mx-md-2 my-5">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-grey text-uppercase font-13">
                            <a href="{{ url('whydavton') }}">
                                <img src="{{ asset('admin/img/back_button.png') }}" alt="" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom px-lg-4 px-1">
                        <div class="col">
                            <p class="my-2 text-uppercases text-green">Edit Record</p>
                        </div>
                    </div>

                    <div class="row mt-3 px-lg-4 px-1">
                        <div class="col-lg-12 mb-5">
                            <form class="" action="" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="col-lg-6 my-2 ">
                                        <div class="px-3 py-2">
{{--                                            <p class="weight-semi-bold">Client Details</p>--}}

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <label>Name</label>
                                                    <input type="text" name="name" value="{{ $record->name }}" class="form-control" />
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <label>Link</label>
                                                    <input type="text" name="link" value="{{ $record->link }}" class="form-control" />
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <label>Order</label>
                                                    <input type="text" name="order" value="{{ $record->order }}" class="form-control" />
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <label>Description</label>
{{--                                                    <input type="text" name="link" placeholder=" Description" class="form-control" />--}}
                                                    <textarea name="description" cols="30" class="col-lg-12" rows="4">{{ $record->description }}</textarea>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <div class="custom-file-container" data-upload-id="myUploader">
                                                        <label class="custom-file-container__custom-file" >
                                                            <input name="logo" type="file" class="form-control" accept="*">
                                                        </label>
                                                    </div>
{{--                                                    <p class="text-blue font-10 mb-0">Maximum size of 1083 x 1083 pixel.</p>--}}
                                                </div>
                                            </div>

{{--                                            <div class="form-row">--}}
{{--                                                <div class="form-group col-lg-7">--}}
{{--                                                    <input id="departmentModalInput" type="text" placeholder="Add Topic" class="form-control"> </div>--}}
{{--                                                <div class="form-group col-lg-3">--}}
{{--                                                    <button id="departmentSubmit" class="btn btn-success btn-block" type="button">Add</button>--}}
{{--                                                </div>--}}
{{--                                                <div class="form-group col-lg-12">--}}
{{--                                                    <p class="text-blue font-10 mb-0">You can create a  maximum of  10 Topics at once by entering a name and adding it.</p>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

{{--                                            <div class="form-row px-1" id="departmentModalItems"></div>--}}

{{--                                            <div class="form-row mt-3">--}}
{{--                                                <div class="form-group col-lg-10">--}}
{{--                                                    <textarea class="form-control" placeholder="Add a course description (Max 500 characters)" rows="3"></textarea>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
                                        </div>
                                    </div>


                                </div>

                                <div class="form-row mt-3">
                                    <div class="form-group col-lg-7">
                                        <div class="px-3 py-2">
                                            <button type="submit" class="btn btn-green px-5 md-btn-block my-2">Save</button>

                                            <button type="button" class="btn btn-outline--green ml-md-4 px-5 md-btn-block my-2">Cancel</button>
                                        </div>
                                    </div>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
