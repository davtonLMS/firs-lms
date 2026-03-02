@extends('layouts.Staff')
@section('content')
    <div id="content">


        <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
            <div class="container-fluid">
                <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto" type="button">
                    <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
                </button>
            </div>
        </nav>

        <div class="row mx-md-2 mt-5">
            <div class="col-md-12">
                <div class="d-flex">
                    <div class="col px-0">
                        <p class="text-dark text-uppercase font-13">
                            <a href="{{ url('sf/setting') }}">
                                <img src="{{ asset('hr/img/back_button.png') }}" alt="go back" class="img-fluid"/> Back</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="row mx-md-2">
                <div class="col-md-12">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                </div>
            </div>
        @endif

        <div class="row mx-md-2">

            <div class="col-md-3 my-3">
                <div class="card--dashboard profile-height-default">
                    <div class="">
                        <div class="text-center" style="background: linear-gradient(180deg, #D7D7D7 25.21%, rgba(215, 215, 215, 0.2) 66.13%, rgba(164, 164, 164, 0) 100%); border-radius: 9px 9px 0px 0px;">
                            <img src="{{ $image }}" class="img-fluid border-0" id="logo_placeholder" style="border-radius: 9px 9px 0px 0px;" alt="Profile photo" />
                        </div>

                        <div class="px-2 text-center mt-3">
                            <form action="{{ url('sf/profile') }}" method="post" enctype="multipart/form-data" id="photo-form">
                                @csrf
                                <div class="d-flex flex-wrap align-items-center justify-content-center mb-2">
                                    <div class="upload-btn-wrapper mr-2">
                                        <button class="btn btn-outline--green font-11 py-1 px-3 cursor-pointer" type="button" onclick="document.getElementById('logo_image').click();">Change Photo</button>
                                        <input id="logo_image" name="image" type="file" accept="image/*" />
                                    </div>
                                    <button type="submit" class="btn btn-green font-11 py-1 px-3" id="save-photo-btn" style="display: none;">Save Photo</button>
                                </div>
                            </form>
                            <script>
                                document.getElementById('logo_image').addEventListener('change', function() {
                                    document.getElementById('save-photo-btn').style.display = this.files.length ? 'inline-block' : 'none';
                                });
                            </script>

                            <div class="row my-3">
                                <div class="font-12 col-lg-7 text-lg-left">Date Added:</div>
                                <div class="font-12 col text-md-right">{{ date('d-m-Y', strtotime($user->created_at)) }}</div>
                            </div>
                            <div class="row my-3">
                                <div class="font-12 col-lg-8 text-lg-left">Courses:</div>
                                <div class="font-12 col text-md-right">{{ $assigned_course }}</div>
                            </div>
                            <div class="row my-3">
                                <div class="font-12 col-lg-8 text-lg-left">Status:</div>
                                <div class="font-12 col text-md-right">{{ $status }}</div>
                            </div>
                            <div class="row my-3">
                                <div class="font-12 col-lg-5 text-lg-left">Department:</div>
                                <div class="font-12 col-lg-7 text-md-right">{{ $department }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8 my-3">
                <div class="card--dashboard pb-4">
                    <div class="d-flex border-bottom">
                        <div class="col px-4">
                            <h5 class="text-grey my-2 weight-semi-bold">My Profile</h5>
                        </div>
                    </div>

                    <div class="row mt-3 px-4 pb-4">
                        <div class="col-lg-12 mt-3 mb-3">
                            <div class="form-row">
                                <div class="form-group col-md-5 mr-md-4">
                                    <label for="first_name" class="text-grey small">First Name</label>
                                    <div class="form-control-plaintext font-12 py-2" id="first_name">{{ $user->firstname }}</div>
                                </div>
                                <div class="form-group col-md-5">
                                    <label for="last_name" class="text-grey small">Last Name</label>
                                    <div class="form-control-plaintext font-12 py-2" id="last_name">{{ $user->lastname }}</div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-5 mr-md-4">
                                    <label for="staff_id" class="text-grey small">Staff ID</label>
                                    <div class="form-control-plaintext font-12 py-2" id="staff_id">{{ $user->staffid }}</div>
                                </div>
                                <div class="form-group col-md-5">
                                    <label for="email" class="text-grey small">Email</label>
                                    <div class="form-control-plaintext font-12 py-2" id="email">{{ $user->email }}</div>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-5 mr-md-4">
                                    <label for="mobile_number" class="text-grey small">Mobile Number</label>
                                    <div class="form-control-plaintext font-12 py-2" id="mobile_number">{{ $user->phone ?? '—' }}</div>
                                </div>
                                <div class="form-group col-md-5">
                                    <label class="text-grey small">Gender</label>
                                    <div class="form-control-plaintext font-12 py-2">{{ $user->gender ? $user->gender->name : '—' }}</div>
                                </div>
                            </div>
                        </div>

                        {{-- Direct report section --}}
                        <div class="col-lg-12 mt-2 mb-0">
                            <div class="d-flex border-bottom mb-3">
                                <h6 class="text-grey weight-semi-bold">Direct Report</h6>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="text-grey small">Reports to</label>
                                    <div class="form-control-plaintext font-12 py-2">
                                        @if($manager_user)
                                            {{ $manager_user->fullname }}
                                            @if($manager_user->email)
                                                <span class="text-muted">({{ $manager_user->email }})</span>
                                            @endif
                                        @else
                                            —
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if($direct_reports && $direct_reports->isNotEmpty())
                                <label class="text-grey small">Direct reports ({{ $direct_reports->count() }})</label>
                                <ul class="list-unstyled font-12 pl-0 mb-0">
                                    @foreach($direct_reports as $report)
                                        <li class="py-1">
                                            {{ $report->fullname }}
                                            @if($report->email)
                                                <span class="text-muted">— {{ $report->email }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <label class="text-grey small">Direct reports</label>
                                <div class="form-control-plaintext font-12 py-2">—</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
