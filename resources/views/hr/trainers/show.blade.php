@extends('layouts.Hr')
@section('content')
<div id="content">
    <div class="position-relative"></div>
    <nav id="navbar" class="navbar navbar-expand-lg navbar-light bg-light d-none display border">
        <div class="container-fluid">
            <button id="sidebarCollapse" class="btn bg-trans d-inline-block d-lg-none ml-auto">
                <i alt="menu" class="fas fa-align-justify text-consolidated"></i>
            </button>
        </div>
    </nav>

    <div class="row mx-md-2 my-5">
        <div class="col-md-12">
            <!-- Header with Back Button and Actions -->
            <div class="row mb-3">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <a href="{{ url('hr/trainers') }}" class="btn btn-link text-dark p-0 mr-3">
                            <i class="fa fa-arrow-left"></i>
                        </a>
                        <p class="text-green text-uppercase mb-0">Trainer Details</p>
                    </div>
                </div>
                <div class="col-lg-6 text-right">
                    <button class="btn btn-outline-success mr-2" data-toggle="modal" data-target="#editModal">
                        <i class="fa fa-pencil mr-2"></i>Edit Profile
                    </button>
                    <form id="delete-trainer-form"
                        action="{{ url('hr/trainers', $trainer->id) }}"
                        method="POST"
                        style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                    <button class="btn btn-danger" onclick="deleteTrainer()">
                        <i class="fa fa-trash mr-2"></i>Delete Profile
                    </button>
                </div>
            </div>

            <hr>

            <!-- Trainer Info Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center mb-4">
                                <div style="width: 80px; height: 80px;" class="mr-3">
                                    @if($trainer->photo)
                                    <img src="{{ asset($trainer->photo) }}"
                                        class="rounded-circle w-100 h-100" style="object-fit: cover;">
                                    @else
                                    <div class="rounded-circle w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                        <span class="h4 text-muted font-weight-bold mb-0">{{ strtoupper(substr($trainer->name, 0, 2)) }}</span>
                                    </div>
                                    @endif
                                </div>
                                <div>
                                    <h4 class="mb-0 font-weight-bold">{{ $trainer->name }}</h4>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <i class="fa fa-briefcase text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Job Title</small>
                                            <p class="mb-0">{{ $trainer->job_title }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <i class="fa fa-calendar text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Date Joined</small>
                                            <p class="mb-0">{{ $trainer->created_at->format('d-m-Y, h:i A') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <i class="fa fa-calendar text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">IR Number </small>
                                            <p class="mb-0">{{ $trainer->ir_number }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <i class="fa fa-calendar text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Years of experience with FIRS</small>
                                            <p class="mb-0">{{ $trainer->years_of_experience_firs }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <i class="fa fa-calendar text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Years of Experience with other relevant organization</small>
                                            <p class="mb-0">{{ $trainer->years_of_experience_other }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <i class="fa fa-calendar text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Academic & professional qualification</small>
                                            <p class="mb-0">{!! nl2br(e($trainer->academic_qualification)) !!}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex">
                                        <i class="fa fa-calendar text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Additional Value</small>
                                            <p class="mb-0">{!! nl2br(e($trainer->additional_value_items)) !!}</p>
                                        </div>
                                    </div>
                                </div>
                                @if($trainer->expertise)
                                <div class="mt-3">
                                    <div class="d-flex">
                                        <i class="fa fa-star text-muted mr-3 mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Expertise</small>
                                            <div class="mt-2">
                                                <span class="badge badge-light text-dark">{{ $trainer->expertise }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>


                        </div>
                    </div>
                </div>
            </div>

            <!-- About Trainer -->
            @if($trainer->bio)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="font-weight-bold mb-3">About Trainer</h5>
                    <p class="text-muted mb-0">{{ $trainer->bio }}</p>
                </div>
            </div>
            @endif

            <!-- Contact Details -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <!-- <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="font-weight-bold mb-0">Contact Details</h5>
                        <button class="btn btn-success btn-sm">
                            <i class="fa fa-paper-plane mr-2"></i>Send Message
                        </button>
                    </div> -->

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fa fa-envelope text-muted mr-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Email Address</small>
                                    <a href="mailto:{{ $trainer->email }}" class="text-primary">{{ $trainer->email }}</a>
                                </div>
                            </div>
                        </div>
                        @if($trainer->phone)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fa fa-phone text-muted mr-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">Phone Number</small>
                                    <a href="tel:{{ $trainer->phone }}" class="text-primary">{{ $trainer->phone }}</a>
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($trainer->linkedin)
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fa fa-linkedin text-muted mr-3 mt-1"></i>
                                <div>
                                    <small class="text-muted d-block">LinkedIn</small>
                                    <a href="{{ $trainer->linkedin }}" target="_blank" class="text-primary">{{ $trainer->linkedin }}</a>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editForm" enctype="multipart/form-data" method="post" action="{{ url('hr/trainers/' . $trainer->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header border-0">
                    <h5 class="modal-title font-weight-bold">Edit Profile</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body px-4">
                    <div class="text-center mb-4">
                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                            style="width: 100px; height: 100px;" id="editPhotoPreview">
                            @if($trainer->photo)
                            <img src="{{ asset($trainer->photo) }}"
                                class="rounded-circle w-100 h-100" style="object-fit: cover;">
                            @else
                            <div class="rounded-circle w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                <span class="h3 text-muted font-weight-bold mb-0">{{ strtoupper(substr($trainer->name, 0, 2)) }}</span>
                            </div>
                            @endif
                        </div>
                        <input type="file" class="d-none" id="editPhotoInput" name="image" accept="image/*">
                        <div class="mt-2">
                            <p class="mb-1 font-weight-bold">Trainer's Picture</p>
                            <p class="text-muted small mb-1">Update photo and personal details.</p>
                            <button type="button" class="btn btn-link p-0"
                                onclick="document.getElementById('editPhotoInput').click()">Update</button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Trainer Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $trainer->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Job Title *</label>
                        <input type="text" class="form-control" name="job_title" value="{{ $trainer->job_title }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Area of Expertise *</label>
                        <input type="text" class="form-control" name="expertise" value="{{ $trainer->expertise }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">IR Number *</label>
                        <input type="text" class="form-control" name="ir_number" value="{{ $trainer->ir_number }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Years of Experience with FIRS *</label>
                        <input type="number" class="form-control" name="years_of_experience_firs" value="{{ $trainer->years_of_experience_firs }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Years of Experience with other relevant organization *</label>
                        <input type="number" class="form-control" name="years_of_experience_other" value="{{ $trainer->years_of_experience_other }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Academic & professional Qualifications *</label>
                        <div id="edit-qualifications-container">
                            @php
                            $qualifications = array_filter(
                            array_map('trim',
                            explode("\n", str_replace('• ', '', $trainer->academic_qualification))
                            )
                            );
                            @endphp

                            @if(count($qualifications) > 0)
                            @foreach($qualifications as $qualification)
                            <div class="qualification-item mb-2 d-flex align-items-center">
                                <input type="text" class="form-control" name="academic_qualification[]" value="{{ $qualification }}" required>
                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-qualification">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            @endforeach
                            @else
                            <div class="qualification-item mb-2 d-flex align-items-center">
                                <input type="text" class="form-control" name="academic_qualification[]" required>
                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-qualification" style="display:none;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="edit-add-qualification">
                            <i class="fas fa-plus"></i> Add Another Qualification
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Additional Value Items</label>
                        <div id="edit-additional-items-container">
                            @php
                            $additionalItems = [];
                            if ($trainer->additional_value_items) {
                            $additionalItems = array_filter(
                            array_map('trim',
                            explode("\n", str_replace('• ', '', $trainer->additional_value_items))
                            )
                            );
                            }
                            @endphp

                            @if(count($additionalItems) > 0)
                            @foreach($additionalItems as $item)
                            <div class="additional-item mb-2 d-flex align-items-center">
                                <input type="text" class="form-control" name="additional_value_items[]" value="{{ $item }}" placeholder="e.g., Certified Trainer">
                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-additional-item">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            @endforeach
                            @else
                            <div class="additional-item mb-2 d-flex align-items-center">
                                <input type="text" class="form-control" name="additional_value_items[]" placeholder="e.g., Certified Trainer">
                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-additional-item" style="display:none;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="edit-add-additional-item">
                            <i class="fas fa-plus"></i> Add Another Item
                        </button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bio *</label>
                        <textarea class="form-control" name="bio" rows="4" maxlength="3000" id="editBioInput" required>{{ $trainer->bio }}</textarea>
                        <div class="text-right text-muted small"><span id="editBioCount">{{ strlen($trainer->bio) }}</span>/3000</div>
                    </div>

                    <h6 class="font-weight-bold mt-4 mb-3">Contact Details</h6>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email Address *</label>
                            <input type="email" class="form-control" name="email" value="{{ $trainer->email }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control" name="phone" value="{{ $trainer->phone }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">LinkedIn Profile</label>
                            <input type="url" class="form-control" name="linkedin" value="{{ $trainer->linkedin }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Facebook Profile</label>
                            <input type="url" class="form-control" name="facebook" value="{{ $trainer->facebook }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>



<script>
    window.deleteTrainer = function() {
        if (confirm('Are you sure you want to delete this trainer?')) {
            document.getElementById('delete-trainer-form').submit();
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        // Photo preview for edit
        const editPhotoInput = document.getElementById('editPhotoInput');
        if (editPhotoInput) {
            editPhotoInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.getElementById('editPhotoPreview');
                        if (preview) {
                            preview.innerHTML = '<img src="' + e.target.result + '" class="rounded-circle w-100 h-100" style="object-fit: cover;">';
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        // Bio character count for edit
        const bioInput = document.getElementById('editBioInput');
        if (bioInput) {
            bioInput.addEventListener('input', function() {
                const counter = document.getElementById('editBioCount');
                if (counter) {
                    counter.textContent = this.value.length;
                }
            });
        }


    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Edit Modal - Add qualification
        const editAddBtn = document.getElementById('edit-add-qualification');
        if (editAddBtn) {
            editAddBtn.addEventListener('click', function() {
                const container = document.getElementById('edit-qualifications-container');

                const newItem = document.createElement('div');
                newItem.className = 'qualification-item mb-2 d-flex align-items-center';
                newItem.innerHTML = `
                <input type="text" class="form-control" name="academic_qualification[]" placeholder="e.g., M.Sc Data Science">
                <button type="button" class="btn btn-sm btn-danger ms-2 remove-qualification">
                    <i class="fas fa-times"></i>
                </button>
            `;

                container.appendChild(newItem);
                updateEditRemoveButtons();
            });
        }

        // Edit Modal - Remove qualification
        const editContainer = document.getElementById('edit-qualifications-container');
        if (editContainer) {
            editContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-qualification') || e.target.closest('.remove-qualification')) {
                    const item = e.target.closest('.qualification-item');
                    item.remove();
                    updateEditRemoveButtons();
                }
            });
        }

        // Show/hide remove buttons in edit modal
        function updateEditRemoveButtons() {
            const items = document.querySelectorAll('#edit-qualifications-container .qualification-item');
            items.forEach((item) => {
                const removeBtn = item.querySelector('.remove-qualification');
                if (items.length > 1) {
                    removeBtn.style.display = 'block';
                } else {
                    removeBtn.style.display = 'none';
                }
            });
        }

        // Initialize on modal open
        $('#editModal').on('shown.bs.modal', function() {
            updateEditRemoveButtons();
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============ EDIT MODAL - QUALIFICATIONS ============
        const editAddQualificationBtn = document.getElementById('edit-add-qualification');
        if (editAddQualificationBtn) {
            editAddQualificationBtn.addEventListener('click', function() {
                const container = document.getElementById('edit-qualifications-container');

                const newItem = document.createElement('div');
                newItem.className = 'qualification-item mb-2 d-flex align-items-center';
                newItem.innerHTML = `
                <input type="text" class="form-control" name="academic_qualification[]" placeholder="e.g., M.Sc Data Science">
                <button type="button" class="btn btn-sm btn-danger ms-2 remove-qualification">
                    <i class="fas fa-times"></i>
                </button>
            `;

                container.appendChild(newItem);
                updateEditQualificationRemoveButtons();
            });
        }

        const editQualContainer = document.getElementById('edit-qualifications-container');
        if (editQualContainer) {
            editQualContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-qualification') || e.target.closest('.remove-qualification')) {
                    const item = e.target.closest('.qualification-item');
                    item.remove();
                    updateEditQualificationRemoveButtons();
                }
            });
        }

        function updateEditQualificationRemoveButtons() {
            const items = document.querySelectorAll('#edit-qualifications-container .qualification-item');
            items.forEach((item) => {
                const removeBtn = item.querySelector('.remove-qualification');
                if (items.length > 1) {
                    removeBtn.style.display = 'block';
                } else {
                    removeBtn.style.display = 'none';
                }
            });
        }

        // ============ EDIT MODAL - ADDITIONAL ITEMS ============
        const editAddAdditionalBtn = document.getElementById('edit-add-additional-item');
        if (editAddAdditionalBtn) {
            editAddAdditionalBtn.addEventListener('click', function() {
                const container = document.getElementById('edit-additional-items-container');

                const newItem = document.createElement('div');
                newItem.className = 'additional-item mb-2 d-flex align-items-center';
                newItem.innerHTML = `
                <input type="text" class="form-control" name="additional_value_items[]" placeholder="e.g., Published Author">
                <button type="button" class="btn btn-sm btn-danger ms-2 remove-additional-item">
                    <i class="fas fa-times"></i>
                </button>
            `;

                container.appendChild(newItem);
                updateEditAdditionalItemRemoveButtons();
            });
        }

        const editAdditionalContainer = document.getElementById('edit-additional-items-container');
        if (editAdditionalContainer) {
            editAdditionalContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-additional-item') || e.target.closest('.remove-additional-item')) {
                    const item = e.target.closest('.additional-item');
                    item.remove();
                    updateEditAdditionalItemRemoveButtons();
                }
            });
        }

        function updateEditAdditionalItemRemoveButtons() {
            const items = document.querySelectorAll('#edit-additional-items-container .additional-item');
            items.forEach((item) => {
                const removeBtn = item.querySelector('.remove-additional-item');
                if (items.length > 1) {
                    removeBtn.style.display = 'block';
                } else {
                    removeBtn.style.display = 'none';
                }
            });
        }

        // Initialize when modal opens
        $('#editModal').on('shown.bs.modal', function() {
            updateEditQualificationRemoveButtons();
            updateEditAdditionalItemRemoveButtons();
        });
    });
</script>
@endsection