@extends('pages.admin.layout')

@section('content')
<div class="page-inner">
    <!-- Go Back Button -->

    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <h2>Forms</h2>
            </div>
        </div>
    </div>

<div class="page-inner">
    <!-- Go Back Button -->
    

    

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success" id="success-message">{{ session('success') }}</div>
    @endif

    <!-- Upload Form -->
    <a href="{{ url()->previous() }}" class="btn btn-secondary mb-3">← Go Back</a>
    <div class="form-upload mb-4">
        <form action="{{ route('pages.admin.forms.store') }}" method="POST" enctype="multipart/form-data" class="form-inline">
            @csrf
            <input type="file" name="file" class="form-control mr-2" required>
            <select name="audience" class="form-control mr-2" required>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
            <button type="submit" class="btn btn-success">Upload</button>
        </form>
    </div>

    <!-- Search -->
    <div class="form-search mb-4">
        <form method="GET" action="{{ route('pages.admin.forms') }}" class="form-inline">
            <input type="text" name="search" placeholder="Search by filename..." value="{{ $search ?? '' }}" class="form-control mr-2">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <!-- Forms Table -->
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <p>Supporting Files to view before downloading (JPEG, PNG, JPG, GIF, PDF)</p>
            <tr>
                <th>Original Filename</th>
                <th>Audience</th>
                <th>Preview</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($forms as $form)
            @php $fileUrl = asset('storage/'.$form->filename); @endphp
            <tr>
                <td>{{ $form->original_filename }}</td>
                <td>{{ ucfirst($form->audience) }}</td>
                <td>
                    <button class="btn btn-info btn-sm view-file"
                        data-id="{{ $form->id }}"
                        data-type="{{ pathinfo($form->filename, PATHINFO_EXTENSION) }}"
                        data-url="{{ $fileUrl }}">
                        View
                    </button>
                </td>
                <td>
                    <button class="btn btn-warning btn-sm edit-form-btn" data-id="{{ $form->id }}">Replace File</button>

                    <form action="{{ route('pages.admin.forms.destroy', $form->id) }}" method="POST" class="delete-form d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>

                    <a href="{{ route('pages.admin.forms.download', $form->id) }}" class="btn btn-success btn-sm">Download</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center text-danger">
                    @if(!empty($search))
                        File not found for "<strong>{{ $search }}</strong>"
                    @else
                        No files uploaded yet.
                    @endif
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<!-- Preview Modal -->
<div id="previewModal" class="modal">
    <span class="close">&times;</span>
    <div class="modal-content" id="modalContent"></div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="modal">
    <span class="close" id="editClose">&times;</span>
    <div class="modal-content">
        <h4>Replace File</h4>
        <form id="editForm" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="file" name="file" class="form-control mb-2" required>
            <select name="audience" class="form-control mb-2" required>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection

@section('custom-css')
<style>
.page-inner { padding: 100px; font-family: Arial, sans-serif; }
.alert-success { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
.modal { display: none; position: fixed; z-index: 1000; padding-top: 60px; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.7); }
.modal-content { margin: auto; padding: 20px; max-width: 800px; background: #fff; border-radius: 8px; }
.modal-content img, .modal-content iframe { width: 100%; height: 400px; }
.close { position: absolute; top: 20px; right: 35px; color: #fff; font-size: 40px; font-weight: bold; cursor: pointer; }
.close:hover { color: #bbb; }
</style>
@endsection

@section('custom-js')
<script>
// Auto-hide success message
setTimeout(() => { 
    let msg = document.getElementById('success-message'); 
    if(msg) msg.style.display='none'; 
}, 3000);

// Delete confirmation
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e){
        if(!confirm('Are you sure you want to delete this file?')) e.preventDefault();
    });
});

// Function to preview Office files
function previewOfficeFile(id, type) {
    const previewContent = document.getElementById('modalContent');
    // You can replace this URL with your route that converts the file to PDF or any viewer
    const previewUrl = `/forms/preview/${id}`;
    previewContent.innerHTML = `<iframe src="${previewUrl}" frameborder="0" style="width:100%; height:80vh;"></iframe>`;
}

// Preview modal
const previewModal = document.getElementById('previewModal');
const previewContent = document.getElementById('modalContent');
const closePreview = document.querySelector('#previewModal .close');

document.querySelectorAll('.view-file').forEach(btn => {
    btn.addEventListener('click', function(){
        const type = btn.dataset.type.toLowerCase();
        const url = btn.dataset.url;
        const id = btn.dataset.id;

        if(['jpg','jpeg','png','gif'].includes(type)){
            previewContent.innerHTML = `<img src="${url}" style="max-width:100%; max-height:80vh;">`;
        } else if(type === 'pdf'){
            previewContent.innerHTML = `<iframe src="${url}" frameborder="0" style="width:100%; height:80vh;"></iframe>`;
        } else if(['pptx','docx','xlsx'].includes(type)){
            previewOfficeFile(id, type);
        } else {
            previewContent.innerHTML = `<p>Cannot preview this file type.</p>`;
        }

        previewModal.style.display = 'block';
    });
});

closePreview.onclick = () => { previewModal.style.display = 'none'; }
window.onclick = e => { if(e.target == previewModal) previewModal.style.display = 'none'; }

// Edit modal
const editModal = document.getElementById('editModal');
const editClose = document.getElementById('editClose');
const editForm = document.getElementById('editForm');

document.querySelectorAll('.edit-form-btn').forEach(btn => {
    btn.addEventListener('click', function(){
        const id = btn.dataset.id;
        editForm.action = "{{ route('pages.admin.forms.update', ':id') }}".replace(':id', id);
        editModal.style.display = 'block';
    });
});

editClose.onclick = () => { editModal.style.display = 'none'; }
window.onclick = e => { if(e.target == editModal) editModal.style.display = 'none'; }
</script>
@endsection


