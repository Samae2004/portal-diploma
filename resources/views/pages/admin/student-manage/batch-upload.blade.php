@extends('pages.admin.layout')

@push('custom-css')
<style>
.upload-area {
    border: 2px dashed #007bff;
    border-radius: 10px;
    padding: 40px;
    text-align: center;
    background-color: #f8f9fa;
    transition: all 0.3s ease;
    cursor: pointer;
    margin-bottom: 20px;
}

.upload-area:hover {
    border-color: #0056b3;
    background-color: #e3f2fd;
}

.upload-area.dragover {
    border-color: #28a745;
    background-color: #d4edda;
}

.upload-area.uploaded {
    border-color: #28a745;
    background-color: #d4edda;
}

.upload-icon {
    font-size: 48px;
    color: #007bff;
    margin-bottom: 15px;
}

.upload-text {
    font-size: 18px;
    color: #6c757d;
    margin-bottom: 10px;
}

.upload-subtext {
    font-size: 14px;
    color: #adb5bd;
}

.progress-container {
    display: none;
    margin-bottom: 20px;
}

.results-container {
    display: none;
    margin-top: 20px;
}

.alert-results {
    border-left: 4px solid #17a2b8;
}

.success-count {
    color: #28a745;
    font-weight: bold;
}

.error-count {
    color: #dc3545;
    font-weight: bold;
}

.duplicate-count {
    color: #ffc107;
    font-weight: bold;
}

.error-list {
    max-height: 300px;
    overflow-y: auto;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    padding: 10px;
    margin-top: 10px;
}

.error-item {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
    padding: 8px;
    margin-bottom: 5px;
    border-radius: 3px;
    font-size: 14px;
}

.btn-upload {
    background-color: #28a745;
    border-color: #28a745;
    padding: 12px 30px;
    font-size: 16px;
}

.btn-upload:hover {
    background-color: #218838;
    border-color: #1e7e34;
}

.btn-upload:disabled {
    background-color: #6c757d;
    border-color: #6c757d;
    cursor: not-allowed;
}

.template-section {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
    border: 1px solid #dee2e6;
}

.template-section h4 {
    color: #495057;
    margin-bottom: 15px;
}

.instructions {
    background-color: #e7f3ff;
    border: 1px solid #b3d9ff;
    border-radius: 5px;
    padding: 15px;
    margin-bottom: 20px;
}

.instructions h5 {
    color: #0056b3;
    margin-bottom: 10px;
}

.instructions ul {
    margin-bottom: 0;
    padding-left: 20px;
}

.instructions li {
    margin-bottom: 5px;
}
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="white_shd full margin_bottom_30">
            <div class="full graph_head">
                <div class="heading1 margin_0">
                    <h2><i class="fa fa-upload"></i> Batch Upload Students</h2>
                </div>
            </div>

            <!-- Instructions Section -->
            <div class="full padding_infor_info">
                <div class="instructions">
                    <h5><i class="fa fa-info-circle"></i> Instructions</h5>
                    <ul>
                        <li>Download the appropriate CSV template based on the role you want to upload</li>
                        <li>Fill in the template with the required information</li>
                        <li>Upload the completed CSV file using the upload area below</li>
                        <li>Review the results and fix any errors before proceeding</li>
                    </ul>
                </div>
            </div>

            <!-- Manual Addition Section -->
            <div class="full padding_infor_info">
                <div class="template-section">
                    <h4><i class="fa fa-user-plus"></i> Manual Addition</h4>
                    <p class="text-muted">Add individual users manually instead of batch uploading</p>
                    <div class="row">
                        <div class="col-md-4">
                            <a href="{{ route('student-manage.create') }}" class="btn btn-success btn-block">
                                <i class="fa fa-user-graduate"></i> Add Student
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('pages.admin.usersmanage') }}?role=teacher" class="btn btn-primary btn-block">
                                <i class="fa fa-chalkboard-teacher"></i> Add Teacher
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('pages.admin.usersmanage') }}?role=admin" class="btn btn-warning btn-block">
                                <i class="fa fa-user-shield"></i> Add Admin
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Template Download Section -->
            <div class="full padding_infor_info">
                <div class="template-section">
                    <h4><i class="fa fa-download"></i> Step 1: Download Template</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="batchRole" class="form-label">Select Role for Template:</label>
                                <select class="form-control" id="batchRole">
                                    <option value="student">Student</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" class="btn btn-primary btn-block" onclick="downloadTemplate()">
                                    <i class="fa fa-download"></i> Download Template
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Upload Section -->
            <div class="full padding_infor_info">
                <h4><i class="fa fa-cloud-upload"></i> Step 2: Upload CSV File</h4>

                <form method="POST" action="{{ route('admin.students.batch-upload.upload') }}" enctype="multipart/form-data" id="uploadForm">
                    @csrf
                    <input type="hidden" name="role" id="selectedRole" value="student">

                    <!-- Upload Area -->
                    <div class="upload-area" onclick="document.getElementById('fileInput').click()">
                        <div class="upload-icon">
                            <i class="fa fa-cloud-upload"></i>
                        </div>
                        <div class="upload-text" id="uploadText">
                            Click to select CSV file or drag and drop here
                        </div>
                        <div class="upload-subtext">
                            Only CSV files are supported (Max: 10MB)
                        </div>
                        <input type="file" id="fileInput" name="file" accept=".csv" style="display: none;" required>
                    </div>

                    <!-- Upload Button -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-upload">
                            <i class="fa fa-upload"></i> Upload and Process
                        </button>
                        <button type="button" class="btn btn-secondary ml-2" onclick="resetUpload()">
                            <i class="fa fa-refresh"></i> Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Results Section -->
            <div class="full padding_infor_info">
                <div class="results-container" id="resultsContainer">
                    <h4><i class="fa fa-chart-bar"></i> Upload Results</h4>

                    <!-- Success Alert -->
                    <div class="alert alert-results" id="resultsAlert">
                        <h5>Import Summary:</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="success-count">
                                    <i class="fa fa-check-circle"></i>
                                    <span id="successCount">0</span> Successful
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="error-count">
                                    <i class="fa fa-times-circle"></i>
                                    <span id="errorCount">0</span> Errors
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="duplicate-count">
                                    <i class="fa fa-exclamation-triangle"></i>
                                    <span id="duplicateCount">0</span> Duplicates
                                </div>
                            </div>
                        </div>

                        <!-- Error Details -->
                        <div id="errorDetails" style="display: none;">
                            <h6 class="mt-3">Error Details:</h6>
                            <div class="error-list" id="errorList"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CSRF Token for AJAX -->
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('custom-js')
<script>
let selectedFile = null;
let isUploading = false;

document.addEventListener('DOMContentLoaded', function() {
    initializeDragAndDrop();

    // Update hidden role input when select changes
    document.getElementById('batchRole').addEventListener('change', function() {
        document.getElementById('selectedRole').value = this.value;
    });
});

function initializeDragAndDrop() {
    const uploadArea = document.getElementById('uploadArea');
    const fileInput = document.getElementById('fileInput');

    // Drag and drop events
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });

    uploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
    });

    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFileSelection(files[0]);
        }
    });

    // File input change
    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            handleFileSelection(e.target.files[0]);
        }
    });
}

function handleFileSelection(file) {
    // Validate file type
    if (!file.name.toLowerCase().endsWith('.csv')) {
        alert('Please select a CSV file only.');
        return;
    }

    // Validate file size (10MB max)
    if (file.size > 10 * 1024 * 1024) {
        alert('File size must be less than 10MB.');
        return;
    }

    selectedFile = file;
    updateUploadArea(file.name);
    document.getElementById('uploadBtn').disabled = false;
}

function updateUploadArea(fileName) {
    const uploadArea = document.getElementById('uploadArea');
    const uploadText = document.getElementById('uploadText');

    uploadArea.classList.add('uploaded');
    uploadText.innerHTML = `<strong>${fileName}</strong><br><small>Click to change file</small>`;
}

function downloadTemplate() {
    const role = document.getElementById('batchRole').value;
    const templateUrl = `/admin/students/batch-upload/template?role=${role}`;

    // Create a temporary link element to trigger download
    const link = document.createElement('a');
    link.href = templateUrl;
    link.download = `${role}_template.csv`;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

function uploadFile() {
    if (!selectedFile) {
        alert('Please select a file first.');
        return;
    }

    if (isUploading) {
        return;
    }

    isUploading = true;
    const uploadBtn = document.getElementById('uploadBtn');
    const resetBtn = document.getElementById('resetBtn');
    const progressContainer = document.getElementById('progressContainer');
    const progressBar = document.getElementById('uploadProgress');
    const progressText = document.getElementById('progressText');

    // Update UI
    uploadBtn.disabled = true;
    uploadBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Uploading...';
    resetBtn.disabled = true;
    progressContainer.style.display = 'block';
    progressBar.style.width = '0%';
    progressText.textContent = 'Preparing upload...';

    // Create FormData
    const formData = new FormData();
    formData.append('file', selectedFile);
    formData.append('role', document.getElementById('batchRole').value);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

    // Upload using XMLHttpRequest for progress tracking
    const xhr = new XMLHttpRequest();

    xhr.upload.addEventListener('progress', function(e) {
        if (e.lengthComputable) {
            const percentComplete = (e.loaded / e.total) * 100;
            progressBar.style.width = percentComplete + '%';
            progressText.textContent = `Uploading... ${Math.round(percentComplete)}%`;
        }
    });

    xhr.addEventListener('load', function() {
        console.log('Upload response status:', xhr.status);
        console.log('Upload response text:', xhr.responseText);

        if (xhr.status === 200) {
            progressText.textContent = 'Processing file...';
            progressBar.style.width = '100%';

            try {
                const response = JSON.parse(xhr.responseText);
                displayResults(response);
            } catch (e) {
                console.error('JSON parse error:', e);
                displayError('Invalid response from server: ' + e.message);
            }
        } else {
            console.error('Upload failed with status:', xhr.status);
            console.error('Response:', xhr.responseText);
            displayError('Upload failed. Status: ' + xhr.status + '. Please try again.');
        }

        // Reset UI
        uploadBtn.disabled = false;
        uploadBtn.innerHTML = '<i class="fa fa-upload"></i> Upload and Process';
        resetBtn.disabled = false;
        isUploading = false;
    });

    xhr.addEventListener('error', function() {
        displayError('Network error occurred. Please try again.');
        resetUpload();
    });

    xhr.addEventListener('abort', function() {
        displayError('Upload was cancelled.');
        resetUpload();
    });

    // Send request
    xhr.open('POST', '/admin/students/batch-upload/upload');
    xhr.send(formData);
}

function displayResults(response) {
    const resultsContainer = document.getElementById('resultsContainer');
    const resultsAlert = document.getElementById('resultsAlert');
    const successCount = document.getElementById('successCount');
    const errorCount = document.getElementById('errorCount');
    const duplicateCount = document.getElementById('duplicateCount');
    const errorDetails = document.getElementById('errorDetails');
    const errorList = document.getElementById('errorList');

    // Update counts
    successCount.textContent = response.successful || 0;
    errorCount.textContent = response.errors || 0;
    duplicateCount.textContent = response.duplicates || 0;

    // Show results
    resultsContainer.style.display = 'block';

    // Show error details if there are errors
    if (response.errors_list && response.errors_list.length > 0) {
        errorList.innerHTML = '';
        response.errors_list.forEach(function(error) {
            const errorItem = document.createElement('div');
            errorItem.className = 'error-item';
            errorItem.textContent = error;
            errorList.appendChild(errorItem);
        });
        errorDetails.style.display = 'block';
    } else {
        errorDetails.style.display = 'none';
    }

    // Scroll to results
    resultsContainer.scrollIntoView({ behavior: 'smooth' });
}

function displayError(message) {
    alert('Error: ' + message);
}

function resetUpload() {
    selectedFile = null;
    isUploading = false;

    // Reset UI
    const uploadArea = document.getElementById('uploadArea');
    const uploadText = document.getElementById('uploadText');
    const uploadBtn = document.getElementById('uploadBtn');
    const resetBtn = document.getElementById('resetBtn');
    const progressContainer = document.getElementById('progressContainer');
    const resultsContainer = document.getElementById('resultsContainer');

    uploadArea.classList.remove('uploaded');
    uploadText.innerHTML = 'Click to select CSV file or drag and drop here';
    uploadBtn.disabled = true;
    resetBtn.disabled = false;
    progressContainer.style.display = 'none';
    resultsContainer.style.display = 'none';

    // Clear file input
    document.getElementById('fileInput').value = '';
}
</script>
@endsection
