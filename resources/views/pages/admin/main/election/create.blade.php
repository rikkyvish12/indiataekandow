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
                                <h4>Add Election 2027 - 2031 Notice / Document</h4>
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

                        <form method="POST" action="{{ route('admin.election.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-8 form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                                           value="{{ old('title') }}" placeholder="e.g., Official Election Notification 2027 - 2031" required>
                                    @error('title')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-4 form-group">
                                    <label for="category">Category <span class="text-danger">*</span></label>
                                    <select id="category" name="category" class="form-control" required>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label for="published_date">Published Date</label>
                                    <input type="date" id="published_date" name="published_date" class="form-control"
                                           value="{{ old('published_date', now()->setTimezone('Asia/Kolkata')->format('Y-m-d')) }}">
                                    @error('published_date')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="published_time">Published Time</label>
                                    <input type="time" id="published_time" name="published_time" class="form-control"
                                           value="{{ old('published_time', now()->setTimezone('Asia/Kolkata')->format('H:i')) }}">
                                    @error('published_time')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="display_order">Display Order</label>
                                    <input type="number" id="display_order" name="display_order" min="1" class="form-control"
                                           value="{{ old('display_order', $nextOrder) }}">
                                    @error('display_order')<small class="text-danger">{{ $message }}</small>@enderror
                                </div>

                                <div class="col-md-3 form-group">
                                    <label for="is_active">Visibility Status</label>
                                    <select id="is_active" name="is_active" class="form-control">
                                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Published (Visible on Website)</option>
                                        <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>Hidden (Draft)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="document_file">Attach Official PDF / Document <small class="text-muted">(PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, WebP — max 20MB)</small></label>
                                <input type="file" id="document_file" name="document_file" class="form-control"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
                                @error('document_file')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Details / Notice Content</label>
                                <textarea id="description" name="description" rows="6" class="form-control ckeditor"
                                          placeholder="Optional detailed announcement, dates, instructions, or returning officer details...">{{ old('description') }}</textarea>
                                @error('description')<small class="text-danger">{{ $message }}</small>@enderror
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Save Entry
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
