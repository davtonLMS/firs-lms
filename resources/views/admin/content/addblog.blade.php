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
                            <a href="{{ url('blog') }}">
                                <img src="{{ asset('admin/img/back_button.png') }}" alt="" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom px-lg-4 px-1">
                        <div class="col">
                            <p class="my-2 text-uppercases text-green">{{ $title ?? '' }}</p>
                        </div>
                    </div>

                    <div class="row mt-3 px-lg-4 px-1">
                        <div class="col-lg-12 mb-5">
                            <form class="" action="" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="col-lg-9 my-2 ">
                                        <div class="px-3 py-2">
{{--                                            <p class="weight-semi-bold">Client Details</p>--}}

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <label>Name</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $blog->name ?? '' }}" />
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-sm-7">
                                                    <select class="custom-selecwt form-control" name="category_id" required>
                                                        <option value="">Select One</option>
                                                        @foreach($category as $cat)
                                                        <option value="{{ $cat->id }}" @if($cat->id == $blog->category_id) {{ 'selected="selected"' }} @endif >{{ $cat->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
{{--                                                <div class="form-group col-sm-5">--}}
{{--                                                    <button id="" class="btn btn-success btn-block font-13" type="button" data-toggle="modal" data-target="#category-modal" style="height: 40px">+ Add New Category</button>--}}
{{--                                                </div>--}}
                                            </div>

{{--                                            <div class="form-row">--}}
{{--                                                <div class="form-group col-lg-11">--}}
{{--                                                    <label>Order</label>--}}
{{--                                                    <input type="text" name="order" class="form-control" value="{{ $content->order ?? '' }}" />--}}
{{--                                                </div>--}}
{{--                                            </div>--}}

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <label>Excerpt</label>
                                                    <textarea name="excerpt" class="tinymce" rows="10">{{ $blog->excerpt ?? '' }}</textarea>
                                                </div>
                                            </div>


                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <label>Content</label>
                                                    <textarea name="content"  class="tinymce" rows="10">{{ $blog->content ?? '' }}</textarea>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <div class="custom-file-container" data-upload-id="myUploader">
                                                        <label class="custom-file-container__custom-file" >
                                                            <input name="thumbnail" type="file" class="form-control" accept="*">
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-group col-lg-11">
                                                    <div class="custom-file-container" data-upload-id="myUploader">
                                                        <label class="custom-file-container__custom-file" >
                                                            <input name="image" type="file" class="form-control" accept="*">
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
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
