@extends('layouts.Hr')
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
                        <p class="text-grey text-uppercase">
                            <a href="{{ url('hr/setting') }}" class="font-13"><img src="{{ asset('hr/img/back_button.svg') }}" alt="back button" class="img-fluid" /> Back</a></p>
                    </div>
                </div>

                <div class="card--dashboard">
                    <div class="d-flex border-bottom">
                        <div class="col">
                            <h5 class="text-grey my-3 weight-semi-bold">Customise dashboard</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4">
                        <div class="col-lg-12 mt-3 mb-5">
                            <form class="" method="post" action="" enctype="multipart/form-data">
                                @csrf
                                <div class="form-row">
                                    <div class="col-lg-4 my-2 border-md-right">
                                        <div class="px-3 py-2 text-center">
                                            <div class="row">
                                                <div class="col-5 pl-0">
                                                    <img src="{{ asset('hr/img/placeholder-logo.png') }}" id="logo_placeholder" alt="Logo Placeholder" class="img-fluid"
                                                         style="width: auto;height: auto;border-radius: 4px;border: 1px solid #ccc;padding: 2px;" />
                                                </div>
                                                <div class="col-7">
                                                    <p class="font-13 mb-0 weight-semi-bold text-left">Upload company logo</p>
                                                    <p class="font-11 mb-2 text-dim text-left">Maximum size of 250px x 40px pixel</p>
                                                </div>
                                            </div>
                                            <div class="upload-btn-wrapper">
                                                <button class="btn btn-green font-11 py-1 px-3 mb-2 cursor-pointer">Upload Logo</button>
                                                <input id="logo_image" name="logo" type="file" />
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-lg-4 my-2 border-md-right">
                                        <div class="px-3 py-2 text-center">
                                            <p class="font-13 mb-2 weight-semi-bold text-left">Domain Url</p>
                                            <div class="form-group row">
                                                <div class="col-sm-7">
                                                    <input type="text" name="domain" disabled value="{{ $company->domain }}" class="form-control" id="domain_url" value="{{ $company->domain }}">
                                                </div>
                                                <label for="domain_url" class="px-0 col-sm-2 col-form-label">.davtonlms.com</label>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-lg-4 my-2">
                                        <div class="px-3 py-2 text-center">

                                            <p class="font-13 mb-2 weight-semi-bold text-left">Select company color</p>

                                            <div class="form-group">
                                                <input type="text" id="hue-demo" class="form-control demo font-13" name="company_color"  data-control="hue" value="{{ $company->color }}">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12 my-2 border-md-right">
                                        <div class="px-3 py-2 text-center">
                                            <p class="font-13 mb-2 weight-semi-bold text-left">Welcome Headline</p>
                                            <div class="form-group row">
                                                <div class="col-sm-7">
                                                    <textarea name="welcome_headline" style="width: 100%;height: 100%;" >{{ $company->headline }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="px-3 py-2 text-center">
                                            <p class="font-13 mb-2 weight-semi-bold text-left">Welcome Body</p>
                                            <div class="form-group row">
                                                <div class="col-sm-7">
                                                    <textarea name="welcome_text" style="width: 100%;height: 100%;" >{{ $company->body }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="px-3 mt-3 w-100">
                                        <p class="font-14 mb-2 weight-semi-bold text-left">Select Home Page Design</p>
                                    </div>

                                    <div class="form-row mt-3 col-lg-12">

                                        <div class="form-group col-lg-12">
                                            <div class="d-flex">
                                                <div class="col">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="home_default" @if($company->design == 'default'){{ 'checked="checked"' }}@endif value="default" name="page_design" class="custom-control-input">
                                                        <label class="custom-control-label small" for="home_default">Default </label>
                                                    </div>
                                                    <img src="{{ asset('hr/img/login1.png') }}" class="img-fluid mt-2" width="180" alt="Default" />
                                                </div>

                                                <div class="col">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="home_style_a" value="style_a" @if($company->design == 'style_a'){{ 'checked="checked"' }}@endif name="page_design" class="custom-control-input">
                                                        <label class="custom-control-label small" for="home_style_a">Style A</label>
                                                    </div>
                                                    <img src="{{ asset('hr/img/login2.png') }}" class="img-fluid mt-2" width="180" alt="Style A" />
                                                </div>

                                                <div class="col">
                                                    <div class="custom-control custom-radio">
                                                        <input type="radio" id="home_style_b" value="style_b" @if($company->design == 'style_b'){{ 'checked="checked"' }}@endif name="page_design" class="custom-control-input">
                                                        <label class="custom-control-label small" for="home_style_b">Style B</label>
                                                    </div>
                                                    <img src="{{ asset('hr/img/login3.png') }}" class="img-fluid mt-2" width="180" alt="Style B" />
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="px-3 mt-3">
                                    <p class="font-14 mb-2 weight-semi-bold text-left">Choose a certificate for your company</p>
                                </div>

                                <div class="form-row mt-3">

                                    <div class="form-group col-lg-12">
                                        <div class="d-flex">
                                            <div class="col">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="default" value="default" name="certificate_type" @if($company->certificate->name == 'Default'){{ 'checked="checked"' }}@endif class="custom-control-input">
                                                    <label class="custom-control-label small" for="default">Default</label>
                                                </div>
                                                <img src="{{ asset('hr/img/cert1.png') }}" class="img-fluid mt-2" width="180" alt="Default" />
                                            </div>

                                            <div class="col">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="style_a" value="style-a" name="certificate_type" @if($company->certificate->name == 'Style A'){{ 'checked="checked"' }}@endif class="custom-control-input">
                                                    <label class="custom-control-label small" for="style_a">Style A</label>
                                                </div>
                                                <img src="{{ asset('hr/img/cert2.png') }}" class="img-fluid mt-2" width="180" alt="Style A" />
                                            </div>

                                            <div class="col">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="style_b" value="style-b" name="certificate_type" @if($company->certificate->name == 'Style B'){{ 'checked="checked"' }}@endif class="custom-control-input">
                                                    <label class="custom-control-label small" for="style_b">Style B</label>
                                                </div>
                                                <img src="{{ asset('hr/img/cert3.png') }}" class="img-fluid mt-2" width="180" alt="Style B" />
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="px-3 mt-3">
                                    <p class="font-14 mb-2 weight-semi-bold text-left">Choose a certificate for Physical or Hybrid Training</p>
                                </div>

                                <div class="form-row mt-3">

                                    <div class="form-group col-lg-12">
                                        <div class="d-flex">
                                            <div class="col">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="default_p" value="default" name="certificate_type_p" @if($company->physicalcertificate->name == 'Default'){{ 'checked="checked"' }}@endif class="custom-control-input">
                                                    
                                                    <label class="custom-control-label small" for="default_p">  Default</label>
                                                </div>
                                                <img src="{{ asset('hr/img/cert1.png') }}" class="img-fluid mt-2" width="180" alt="Default" />
                                            </div>

                                            <div class="col">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="style_a_p" value="style-a" name="certificate_type_p" @if($company->physicalcertificate->name == 'Style A'){{ 'checked="checked"' }}@endif class="custom-control-input">
                                                    <label class="custom-control-label small" for="style_a_p"> Style A</label>
                                                </div>
                                                <img src="{{ asset('hr/img/cert2.png') }}" class="img-fluid mt-2" width="180" alt="Style A" />
                                            </div>

                                            <div class="col">
                                                <div class="custom-control custom-radio">
                                                    <input type="radio" id="style_b_p" value="style-b" name="certificate_type_p" @if($company->physicalcertificate->name == 'Style B'){{ 'checked="checked"' }}@endif class="custom-control-input">
                                                    <label class="custom-control-label small" for="style_b_p">Style B</label>
                                                </div>
                                                <img src="{{ asset('hr/img/cert3.png') }}" class="img-fluid mt-2" width="180" alt="Style B" />
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <div class="form-row mt-3 ml-auto">
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-green px-4 md-btn-block my-2">Save Changes</button>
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
