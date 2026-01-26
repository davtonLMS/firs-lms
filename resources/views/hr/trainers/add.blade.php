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
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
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
                        <!-- <select class="custom-select select2 filter form-select" name="job_title" required>
                            <option value="">Select Title</option>
                            <option value="Data Scientist">Data Scientist</option>
                            <option value="Software Engineer">Software Engineer</option>
                        </select> -->
                        <input type="text" class="form-control" name="job_title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Area of Expertise *</label>
                        <input type="text" class="form-control" name="expertise" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bio *</label>
                        <textarea class="form-control" name="bio" rows="4" maxlength="3000" id="BioInputField" required></textarea>
                        <div class="text-end text-muted small"><span id="bioCount">0</span>/3000</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">IR Number *</label>
                        <input type="text" class="form-control" name="ir_number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Years of Experience with FIRS *</label>
                        <input type="number" class="form-control" name="years_of_experience_firs" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Years of Experience with other relevant organization *</label>
                        <input type="number" class="form-control" name="years_of_experience_other" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Academic & professional Qualifications *</label>
                        <div id="qualifications-container">
                            <div class="qualification-item mb-2 d-flex align-items-center">
                                <input type="text" class="form-control" name="academic_qualification[]" required placeholder="e.g., B.Sc Computer Science">
                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-qualification" style="display:none;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-qualification">
                            <i class="fas fa-plus"></i> Add Another Qualification
                        </button>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Additional Value Items</label>
                        <div id="additional-items-container">
                            <div class="additional-item mb-2 d-flex align-items-center">
                                <input type="text" class="form-control" name="additional_value_items[]" placeholder="e.g., Certified Trainer">
                                <button type="button" class="btn btn-sm btn-danger ms-2 remove-additional-item" style="display:none;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="add-additional-item">
                            <i class="fas fa-plus"></i> Add Another Item
                        </button>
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
    document.addEventListener('DOMContentLoaded', function() {
        let qualificationCount = 1;

        // Add new qualification field
        document.getElementById('add-qualification').addEventListener('click', function() {
            qualificationCount++;
            const container = document.getElementById('qualifications-container');

            const newItem = document.createElement('div');
            newItem.className = 'qualification-item mb-2 d-flex align-items-center';
            newItem.innerHTML = `
            <input type="text" class="form-control" name="academic_qualification[]" placeholder="e.g., M.Sc Data Science">
            <button type="button" class="btn btn-sm btn-danger ms-2 remove-qualification">
                <i class="fas fa-times"></i>
            </button>
        `;

            container.appendChild(newItem);
            updateRemoveButtons();
        });

        // Remove qualification field
        document.getElementById('qualifications-container').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-qualification') || e.target.closest('.remove-qualification')) {
                const item = e.target.closest('.qualification-item');
                item.remove();
                qualificationCount--;
                updateRemoveButtons();
            }
        });

        // Show/hide remove buttons
        function updateRemoveButtons() {
            const items = document.querySelectorAll('.qualification-item');
            items.forEach((item, index) => {
                const removeBtn = item.querySelector('.remove-qualification');
                if (items.length > 1) {
                    removeBtn.style.display = 'block';
                } else {
                    removeBtn.style.display = 'none';
                }
            });
        }
    });
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ============ ACADEMIC QUALIFICATIONS ============
    let qualificationCount = 1;

    // Add new qualification field
    document.getElementById('add-qualification').addEventListener('click', function() {
        qualificationCount++;
        const container = document.getElementById('qualifications-container');
        
        const newItem = document.createElement('div');
        newItem.className = 'qualification-item mb-2 d-flex align-items-center';
        newItem.innerHTML = `
            <input type="text" class="form-control" name="academic_qualification[]" placeholder="e.g., M.Sc Data Science">
            <button type="button" class="btn btn-sm btn-danger ms-2 remove-qualification">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        container.appendChild(newItem);
        updateQualificationRemoveButtons();
    });

    // Remove qualification field
    document.getElementById('qualifications-container').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-qualification') || e.target.closest('.remove-qualification')) {
            const item = e.target.closest('.qualification-item');
            item.remove();
            qualificationCount--;
            updateQualificationRemoveButtons();
        }
    });

    // Show/hide remove buttons for qualifications
    function updateQualificationRemoveButtons() {
        const items = document.querySelectorAll('.qualification-item');
        items.forEach((item, index) => {
            const removeBtn = item.querySelector('.remove-qualification');
            if (items.length > 1) {
                removeBtn.style.display = 'block';
            } else {
                removeBtn.style.display = 'none';
            }
        });
    }

    // ============ ADDITIONAL VALUE ITEMS ============
    let additionalItemCount = 1;

    // Add new additional item field
    const addAdditionalBtn = document.getElementById('add-additional-item');
    if (addAdditionalBtn) {
        addAdditionalBtn.addEventListener('click', function() {
            additionalItemCount++;
            const container = document.getElementById('additional-items-container');
            
            const newItem = document.createElement('div');
            newItem.className = 'additional-item mb-2 d-flex align-items-center';
            newItem.innerHTML = `
                <input type="text" class="form-control" name="additional_value_items[]" placeholder="e.g., Published Author">
                <button type="button" class="btn btn-sm btn-danger ms-2 remove-additional-item">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            container.appendChild(newItem);
            updateAdditionalItemRemoveButtons();
        });
    }

    // Remove additional item field
    const additionalContainer = document.getElementById('additional-items-container');
    if (additionalContainer) {
        additionalContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-additional-item') || e.target.closest('.remove-additional-item')) {
                const item = e.target.closest('.additional-item');
                item.remove();
                additionalItemCount--;
                updateAdditionalItemRemoveButtons();
            }
        });
    }

    // Show/hide remove buttons for additional items
    function updateAdditionalItemRemoveButtons() {
        const items = document.querySelectorAll('.additional-item');
        items.forEach((item) => {
            const removeBtn = item.querySelector('.remove-additional-item');
            if (items.length > 1) {
                removeBtn.style.display = 'block';
            } else {
                removeBtn.style.display = 'none';
            }
        });
    }

    // Initialize remove buttons on page load
    updateQualificationRemoveButtons();
    updateAdditionalItemRemoveButtons();
});
</script>