@extends('layouts.admin.admin')

@section('content')
<div id="content" class="main-content">
    <div class="container">
        <div class="row layout-top-spacing">
            <div class="col-lg-12 col-12 layout-spacing">
                <div class="statbox widget box box-shadow">
                    <div class="widget-header">
                        <div class="row align-items-center">
                            <div class="col-md-6 col-12">
                                <h4>Edit Election 2027 - 2031 Entry</h4>
                            </div>
                            <div class="col-md-6 col-12 text-md-right mt-2 mt-md-0">
                                <a href="{{ route('admin.election.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left mr-1"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="widget-content widget-content-area">
                        @include('layouts.admin.alerts')

                        <form method="POST" action="{{ route('admin.election.update', $election->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                                           value="{{ old('title', $election->title) }}" required>
                                    @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="category">Category <span class="text-danger">*</span></label>
                                    <select id="category" name="category" class="form-control" required>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category', $election->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label for="published_date">Published Date</label>
                                    <input type="date" id="published_date" name="published_date" class="form-control"
                                           value="{{ old('published_date', optional($election->published_date)->format('Y-m-d')) }}">
                                    @error('published_date')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="published_time">Published Time</label>
                                    <input type="time" id="published_time" name="published_time" class="form-control"
                                           value="{{ old('published_time', $election->publishedTimeForInput()) }}">
                                    @error('published_time')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="display_order">Display Order</label>
                                    <input type="number" id="display_order" name="display_order" min="1" class="form-control"
                                           value="{{ old('display_order', $election->display_order) }}">
                                    @error('display_order')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="is_active">Visibility Status</label>
                                    <select id="is_active" name="is_active" class="form-control">
                                        <option value="1" {{ old('is_active', $election->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>Published (Visible on Website)</option>
                                        <option value="0" {{ old('is_active', $election->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>Hidden (Draft)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="document_file">Replace Official PDF / Document <small class="text-muted">(PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, WebP — max 20MB)</small></label>
                                @if ($election->document_file)
                                    <div class="mb-2 d-flex align-items-center flex-wrap" style="gap: 14px;">
                                        <a href="{{ url($election->document_file) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-file-pdf mr-1"></i> Current Attached File
                                        </a>
                                        <label class="mb-0 d-inline-flex align-items-center" style="cursor:pointer; gap:6px; font-weight:400;">
                                            <input type="checkbox" name="remove_document" value="1">
                                            <span>Remove current file</span>
                                        </label>
                                    </div>
                                @endif
                                <input type="file" id="document_file" name="document_file" class="form-control"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
                                @error('document_file')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Details / Notice Content</label>
                                <textarea id="description" name="description" rows="6" class="form-control ckeditor">{{ old('description', $election->description) }}</textarea>
                                @error('description')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Update Entry
                                </button>
                                <a href="{{ route('admin.election.index') }}" class="btn btn-outline-secondary ml-2">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
