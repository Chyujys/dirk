@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<style>
    .edit-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .edit-card {
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .edit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 25px 70px rgba(0,0,0,0.12);
    }
    
    .edit-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 35px;
        position: relative;
        overflow: hidden;
    }
    
    .edit-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(10deg); }
    }
    
    .edit-header h4 {
        margin: 0;
        font-weight: 700;
        font-size: 28px;
        color: #ffffff;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 12px;
        position: relative;
        z-index: 1;
    }
    
    .header-icon {
        background: rgba(255,255,255,0.2);
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        backdrop-filter: blur(10px);
    }
    
    .form-section {
        padding: 35px;
    }
    
    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .section-icon {
        color: #667eea;
        font-size: 20px;
    }
    
    .form-group {
        margin-bottom: 24px;
        position: relative;
    }
    
    label {
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 8px;
        font-size: 14px;
        display: block;
        transition: color 0.2s;
    }
    
    .form-control, .form-select {
        border-radius: 14px;
        padding: 14px 18px;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
        font-size: 15px;
        background: #f8fafc;
    }
    
    .form-control:hover, .form-select:hover {
        border-color: #cbd5e0;
        background: #ffffff;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        background: #ffffff;
        outline: none;
    }
    
    .form-control:focus + label,
    .form-select:focus + label {
        color: #667eea;
    }
    
    .input-icon {
        position: absolute;
        right: 18px;
        top: 42px;
        color: #a0aec0;
        font-size: 18px;
        pointer-events: none;
    }
    
    .required-badge {
        color: #f56565;
        font-weight: 700;
        margin-left: 4px;
    }
    
    .invalid-feedback {
        display: block;
        margin-top: 6px;
        font-size: 13px;
        color: #f56565;
        font-weight: 500;
    }
    
    .is-invalid {
        border-color: #f56565 !important;
        background: #fff5f5 !important;
    }
    
    .is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(245, 101, 101, 0.1) !important;
    }
    
    /* Image Upload Styles */
    .image-upload-section {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
    }

    .current-image-container {
        text-align: center;
        margin-bottom: 20px;
    }

    .current-image {
        max-width: 250px;
        max-height: 350px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        margin: 0 auto 20px;
        display: block;
    }

    .image-upload-container {
        border: 3px dashed #cbd5e0;
        border-radius: 14px;
        padding: 30px;
        text-align: center;
        background: #ffffff;
        transition: all 0.3s;
        cursor: pointer;
    }

    .image-upload-container:hover {
        border-color: #667eea;
        background: #f7faff;
    }

    .image-upload-container.dragover {
        border-color: #667eea;
        background: #eef2ff;
        transform: scale(1.02);
    }

    .image-preview {
        max-width: 250px;
        max-height: 350px;
        margin: 20px auto;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .upload-icon {
        font-size: 48px;
        color: #667eea;
        margin-bottom: 15px;
    }

    .upload-text {
        color: #718096;
        font-size: 14px;
    }

    .file-input {
        display: none;
    }

    .btn-image-action {
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        margin: 5px;
        cursor: pointer;
        transition: all 0.3s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-change-image {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-change-image:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-remove-image {
        background: #f56565;
        color: white;
    }

    .btn-remove-image:hover {
        background: #e53e3e;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(245, 101, 101, 0.3);
    }

    .btn-cancel-upload {
        background: #718096;
        color: white;
    }

    .btn-cancel-upload:hover {
        background: #4a5568;
    }
    
    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 25px 35px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        margin-top: 20px;
    }
    
    .btn-back {
        background: #ffffff;
        border: 2px solid #e2e8f0;
        padding: 14px 28px;
        border-radius: 14px;
        font-weight: 600;
        color: #4a5568;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }
    
    .btn-back:hover {
        background: #f7fafc;
        border-color: #cbd5e0;
        color: #2d3748;
        transform: translateX(-4px);
    }
    
    .btn-update {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 14px 32px;
        border-radius: 14px;
        font-weight: 600;
        color: #ffffff;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
        background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
    }
    
    .btn-update:active {
        transform: translateY(0);
    }
    
    .row-separator {
        margin-bottom: 30px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .edit-header h4 {
            font-size: 22px;
        }
        
        .form-section {
            padding: 25px 20px;
        }
        
        .form-actions {
            flex-direction: column-reverse;
            padding: 20px;
        }
        
        .btn-back, .btn-update {
            width: 100%;
            justify-content: center;
        }
    }
    
    /* Smooth entrance animation */
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .edit-card {
        animation: slideUp 0.5s ease-out;
    }
</style>

<div class="edit-container">
    <div class="edit-card">

        <div class="edit-header">
            <h4>
                <span class="header-icon">
                    <i class="bi bi-pencil-square"></i>
                </span>
                Edit Book Details
            </h4>
        </div>

        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-section">

                <!-- Image Section -->
                <div class="section-title">
                    <i class="bi bi-image section-icon"></i>
                    Book Cover Image
                </div>

                <div class="image-upload-section">
                    <!-- Current Image Display -->
                    @if($book->image)
                    <div id="currentImageContainer" class="current-image-container">
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="current-image">
                        <div>
                            <button type="button" class="btn-image-action btn-change-image" onclick="showUploadSection()">
                                <i class="bi bi-arrow-repeat"></i> Change Image
                            </button>
                            <button type="button" class="btn-image-action btn-remove-image" onclick="removeCurrentImage()">
                                <i class="bi bi-trash"></i> Remove Image
                            </button>
                        </div>
                    </div>
                    @endif

                    <!-- Upload New Image Section -->
                    <div class="image-upload-container" id="imageUploadContainer" 
                         style="{{ $book->image ? 'display: none;' : '' }}" 
                         onclick="document.getElementById('imageInput').click()">
                        <div id="uploadPlaceholder">
                            <div class="upload-icon">📚</div>
                            <h5 style="color: #2d3748; margin-bottom: 10px;">Click to upload new book cover</h5>
                            <p class="upload-text">or drag and drop here</p>
                            <p class="upload-text text-muted">PNG, JPG, GIF up to 2MB</p>
                        </div>
                        <div id="imagePreviewContainer" style="display: none;">
                            <img id="imagePreview" src="" alt="Preview" class="image-preview">
                            <br>
                            <button type="button" class="btn-image-action btn-cancel-upload" onclick="cancelNewImage(event)">
                                <i class="bi bi-x-circle"></i> Cancel
                            </button>
                        </div>
                    </div>
                    
                    <input type="file" name="image" id="imageInput" class="file-input" accept="image/*" onchange="previewImage(event)">
                    <input type="hidden" name="remove_image" id="removeImageInput" value="0">
                    
                    @error('image')
                        <div class="invalid-feedback" style="display: block; text-align: center; margin-top: 10px;">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Basic Information Section -->
                <div class="section-title">
                    <i class="bi bi-info-circle section-icon"></i>
                    Basic Information
                </div>

                <div class="row row-separator">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="title">
                                Book Title <span class="required-badge">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror"
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title', $book->title) }}" 
                                   placeholder="Enter the book title"
                                   required>
                            <i class="bi bi-book input-icon"></i>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="author">
                                Author <span class="required-badge">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('author') is-invalid @enderror"
                                   id="author" 
                                   name="author" 
                                   value="{{ old('author', $book->author) }}" 
                                   placeholder="Author name"
                                   required>
                            <i class="bi bi-person input-icon"></i>
                            @error('author')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="isbn">
                                ISBN <span class="required-badge">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('isbn') is-invalid @enderror"
                                   id="isbn" 
                                   name="isbn" 
                                   value="{{ old('isbn', $book->isbn) }}" 
                                   placeholder="ISBN number"
                                   required>
                            <i class="bi bi-upc-scan input-icon"></i>
                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Classification Section -->
                <div class="section-title">
                    <i class="bi bi-tag section-icon"></i>
                    Classification
                </div>

                <div class="row row-separator">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="category">
                                Category <span class="required-badge">*</span>
                            </label>
                            <select class="form-select @error('category') is-invalid @enderror"
                                    id="category" 
                                    name="category" 
                                    required>
                                <option value="">Select Category</option>
                                @foreach(['Fiction','Non-Fiction','Science','History','Biography','Technology','Fantasy','Mystery'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $book->category) == $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            <i class="bi bi-folder input-icon"></i>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="publication_year">
                                Publication Year <span class="required-badge">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control @error('publication_year') is-invalid @enderror"
                                   id="publication_year" 
                                   name="publication_year"
                                   value="{{ old('publication_year', $book->publication_year) }}"
                                   min="1900" 
                                   max="{{ date('Y') }}" 
                                   placeholder="YYYY"
                                   required>
                            <i class="bi bi-calendar-event input-icon"></i>
                            @error('publication_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Inventory & Pricing Section -->
                <div class="section-title">
                    <i class="bi bi-box-seam section-icon"></i>
                    Inventory & Pricing
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="quantity">
                                Quantity <span class="required-badge">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control @error('quantity') is-invalid @enderror"
                                   id="quantity" 
                                   name="quantity" 
                                   value="{{ old('quantity', $book->quantity) }}"
                                   min="0" 
                                   placeholder="Available stock"
                                   required>
                            <i class="bi bi-123 input-icon"></i>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="price">
                                Price (₱) <span class="required-badge">*</span>
                            </label>
                            <input type="number" 
                                   step="0.01" 
                                   class="form-control @error('price') is-invalid @enderror"
                                   id="price" 
                                   name="price" 
                                   value="{{ old('price', $book->price) }}"
                                   min="0" 
                                   placeholder="0.00"
                                   required>
                            <i class="bi bi-currency-dollar input-icon"></i>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('books.index') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>

                <button type="submit" class="btn-update">
                    <i class="bi bi-check-circle"></i> Update Book
                </button>
            </div>

        </form>

    </div>
</div>

<script>
// Show upload section when changing image
function showUploadSection() {
    document.getElementById('currentImageContainer').style.display = 'none';
    document.getElementById('imageUploadContainer').style.display = 'block';
}

// Remove current image permanently
function removeCurrentImage() {
    if (confirm('Are you sure you want to remove the current image?')) {
        document.getElementById('removeImageInput').value = '1';
        document.getElementById('currentImageContainer').style.display = 'none';
        document.getElementById('imageUploadContainer').style.display = 'block';
    }
}

// Preview new image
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

// Cancel new image upload
function cancelNewImage(event) {
    event.stopPropagation();
    document.getElementById('imageInput').value = '';
    document.getElementById('imagePreview').src = '';
    document.getElementById('uploadPlaceholder').style.display = 'block';
    document.getElementById('imagePreviewContainer').style.display = 'none';
    
    @if($book->image)
    document.getElementById('currentImageContainer').style.display = 'block';
    document.getElementById('imageUploadContainer').style.display = 'none';
    @endif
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