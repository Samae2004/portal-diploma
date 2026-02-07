@extends('pages.student.layout')

@section('content')
<div class="page-inner">
    <div class="row column_title">
        <div class="col-md-12">
            <div class="page_title">
                <h2>Forms</h2>
            </div>
        </div>
    </div>

    <!-- Search -->
    <div class="form-search mb-4">
        <form method="GET" action="{{ route('student.forms') }}" class="form-inline">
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
                <th>Preview</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($forms as $form)
            @php $fileUrl = asset('storage/'.$form->filename); @endphp
            <tr>
                <td>{{ $form->original_filename }}</td>
                <td>
                    <button class="btn btn-info btn-sm view-file"
                        data-id="{{ $form->id }}"
                        data-type="{{ pathinfo($form->filename, PATHINFO_EXTENSION) }}"
                        data-url="{{ $fileUrl }}">
                        View
                    </button>
                </td>
                <td>
                    <a href="{{ route('pages.admin.forms.download', $form->id) }}" class="btn btn-success btn-sm">Download</a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center text-danger">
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
@endsection

@section('custom-css')
<style>
.page-inner { padding: 100px; font-family: Arial, sans-serif; }
.modal { display: none; position: fixed; z-index: 1000; padding-top: 60px; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.7); }
.modal-content { margin: auto; padding: 20px; max-width: 800px; background: #fff; border-radius: 8px; }
.modal-content img, .modal-content iframe { width: 100%; height: 400px; }
.close { position: absolute; top: 20px; right: 35px; color: #fff; font-size: 40px; font-weight: bold; cursor: pointer; }
.close:hover { color: #bbb; }
</style>
@endsection

@section('custom-js')
<script>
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
            previewContent.innerHTML = `<iframe src="/forms/preview/${id}" frameborder="0" style="width:100%; height:80vh;"></iframe>`;
        } else {
            previewContent.innerHTML = `<p>Cannot preview this file type.</p>`;
        }

        previewModal.style.display = 'block';
    });
});

closePreview.onclick = () => { previewModal.style.display = 'none'; }
window.onclick = e => { if(e.target == previewModal) previewModal.style.display = 'none'; }
</script>
@endsection
