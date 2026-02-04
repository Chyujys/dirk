@extends('layouts.app')

@section('title', 'Add New Book')

@section('content')
<style>
    /* Image Upload Styles */
    .image-upload-container {
        border: 3px dashed #dee2e6;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        background: #f8f9fa;
        transition: all 0.3s;
        cursor: pointer;
    }

    .image-upload-container:hover {
        border-color: #0d6efd;
        background: #e7f1ff;
    }

    .image-upload-container.dragover {
        border-color: #0d6efd;
        background: #d0e7ff;
        transform: scale(1.02);
    }

    .image-preview {
        max-width: 300px;
        max-height: 400px;
        margin: 20px auto;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .upload-icon {
        font-size: 48px;
        color: #0d6efd;
        margin-bottom: 15px;
    }

    .upload-text {
        color: #6c757d;
        font-size: 14px;
    }

    .file-input {
        display: none;
    }

    .remove-image-btn {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
        font-size: 14px;
        margin-top: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .remove-image-btn:hover {
        background: #c82333;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(220, 53, 69, 0.3);
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">

            <div class="card border-0 shadow-lg rounded-4">
                <!-- Header -->
                <div class="card-header text-white rounded-top-4"
                     style="background: linear-gradient(135deg, #0d6efd, #6610f2);">
                    <h4 class="mb-0 d-flex align-items-center">
                        <i class="bi bi-bookmark-plus me-2 fs-4"></i>
                        Add New Book
                    </h4>
                </div>

                <!-- Body -->
                <div class="card-body p-4">
                    <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3">
                            <!-- Image Upload Section -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">📸 Book Cover Image</label>
                                <div class="image-upload-container" id="imageUploadContainer" onclick="document.getElementById('imageInput').click()">
                                    <div id="uploadPlaceholder">
                                        <div class="upload-icon">📚</div>
                                        <h5>Click to upload book cover</h5>
                                        <p class="upload-text">or drag and drop here</p>
                                        <p class="upload-text text-muted">PNG, JPG, GIF up to 2MB</p>
                                    </div>
                                    <div id="imagePreviewContainer" style="display: none;">
                                        <img id="imagePreview" src="" alt="Preview" class="image-preview">
                                        <br>
                                        <button type="button" class="remove-image-btn" onclick="removeImage(event)">
                                            <i class="bi bi-trash"></i> Remove Image
                                        </button>
                                    </div>
                                </div>
                                <input type="file" name="image" id="imageInput" class="file-input" accept="image/*" onchange="previewImage(event)">
                                @error('image')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Title -->
                            <div class="col-12">
                                <label class="form-label fw-semibold">Book Title</label>
                                <input type="text"
                                       class="form-control form-control-lg @error('title') is-invalid @enderror"
                                       name="title" value="{{ old('title') }}" placeholder="Enter book title">
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Author -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Author</label>
                                <input type="text"
                                       class="form-control @error('author') is-invalid @enderror"
                                       name="author" value="{{ old('author') }}" placeholder="Author name">
                                @error('author')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- ISBN -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">ISBN</label>
                                <input type="text"
                                       class="form-control @error('isbn') is-invalid @enderror"
                                       name="isbn" value="{{ old('isbn') }}" placeholder="ISBN number">
                                @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Category -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Category</label>
                                <select class="form-select @error('category') is-invalid @enderror" name="category">
                                    <option value="">Choose category</option>
                                    @foreach(['Fiction','Non-Fiction','Science','History','Biography','Technology','Fantasy','Mystery','Horror'] as $cat)
                                        <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>
                                            {{ $cat }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Year -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Publication Year</label>
                                <input type="number"
                                       class="form-control @error('publication_year') is-invalid @enderror"
                                       name="publication_year"
                                       min="1900" max="{{ date('Y') }}"
                                       value="{{ old('publication_year') }}">
                                @error('publication_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Quantity -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Quantity</label>
                                <input type="number"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       name="quantity" value="{{ old('quantity') }}">
                                @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <!-- Price -->
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Price (₱)</label>
                                <input type="number" step="0.01"
                                       class="form-control @error('price') is-invalid @enderror"
                                       name="price" value="{{ old('price') }}">
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <button type="submit" class="btn btn-primary px-5 shadow-sm">
                                <i class="bi bi-save me-1"></i> Save Book
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
// Image preview function
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('uploadPlaceholder').style.display = 'none';
            document.getElementById('imagePreviewContainer').style.display = 'block';
        }
        reader.readAsDataURL(file);
    }
}

// Remove image function
function removeImage(event) {
    event.stopPropagation();
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreview').src = '';
    document.getElementById('uploadPlaceholder').style.display = 'block';
    document.getElementById('imagePreviewContainer').style.display = 'none';
}

// Drag and drop functionality
const container = document.getElementById('imageUploadContainer');

container.addEventListener('dragover', (e) => {
    e.preventDefault();
    container.classList.add('dragover');
});

container.addEventListener('dragleave', () => {
    container.classList.remove('dragover');
});

container.addEventListener('drop', (e) => {
    e.preventDefault();
    container.classList.remove('dragover');
    
    const files = e.dataTransfer.files;
    if (files.length > 0) {
        document.getElementById('imageInput').files = files;
        previewImage({ target: { files: files } });
    }
});
</script>

@endsection