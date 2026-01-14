@extends('layouts.Hr')
@section('content')
<div id="content">
    <div class="position-relative"></div>
    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto"> <i alt="menu" class="fas fa-align-justify text-consolidated"></i> </button>
        </div>
    </nav>
    <div class="row mx-md-2 my-5 ">
        <div class="col-md-12">
            <form id="addTrainerForm" enctype="multipart/form-data" method="POST" action="{{ url('hr/trainers') }}">
                @csrf
                <div class="">
                    <h5 class="modal-title fw-bold">Add Trainer</h5>
                </div>
                <div class=" px-4">
                    <div class="text-center mb-4">
                        <div class="mx-auto rounded-circle bg-light d-flex align-items-center justify-content-center"
                            style="width: 100px; height: 100px;" id="photoPreview">
                            <span class="text-muted fs-3 fw-bold">OR</span>
                        </div>
                        <input type="file" class="d-none" id="photoInput" name="image" accept="image/*">
                        <div class="mt-2">
                            <p class="mb-1 fw-bold">Trainer's Picture</p>
                            <button type="button" class="btn btn-link"
                                onclick="document.getElementById('photoInput').click()">Upload</button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trainer Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Job Title *</label>
                        <select class="custom-select select2 filter form-select" name="job_title" required>
                            <option value="">Select Title</option>
                            <option value="Data Scientist">Data Scientist</option>
                            <option value="Software Engineer">Software Engineer</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Area of Expertise *</label>
                        <select class=" custom-select select2 filter form-select" name="expertise" required>
                            <option value="">Select Expertise</option>
                            <option value="Leadership">Leadership</option>
                            <option value="Technical Skills">Technical Skills</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bio *</label>
                        <textarea class="form-control" name="bio" rows="4" maxlength="3000" id="BioInputField" required></textarea>
                        <div class="text-end text-muted small"><span id="bioCount">0</span>/3000</div>
                    </div>

                    <h6 class="fw-bold mt-4 mb-3">Contact Details</h6>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" name="phone">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">LinkedIn Profile</label>
                        <input type="url" class="form-control" name="linkedin">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <a href="{{ url('hr/trainers') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Add Trainer</button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>

</script>