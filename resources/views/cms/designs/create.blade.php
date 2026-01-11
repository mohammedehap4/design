@extends('cms.parent')

@section('title', 'Create Design')
@section('main-title', 'Designs')
@section('breadcrumb-main', 'Designs')
@section('breadcrumb-sub', 'Create')

@section('content')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Create New Design</h3>
    </div>
    
    <form method="POST" action="{{ route('designs.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            
            
            <div class="form-group">
                <label for="category_id">Category</label>
                <select class="form-control" name="category_id" id="category_id">
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->DesignName }}</option>
                    @endforeach
                </select>
            </div>

           
            <div class="form-group">
                <label for="title">Design Title</label>
                <input type="text" class="form-control" name="title" id="title" placeholder="Enter title" value="{{ old('title') }}">
            </div>

           
            <div class="form-group">
                <label for="image">Design Image</label>
                <div class="input-group">
                    <div class="custom-file">
                        <input type="file" class="custom-file-input" name="image" id="image">
                        <label class="custom-file-label" for="image">Choose file</label>
                    </div>
                </div>
            </div>

           
            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" name="description" id="description" rows="4" placeholder="Enter description">{{ old('description') }}</textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save Design</button>
            <a href="{{ route('designs.index') }}" class="btn btn-default">Cancel</a>
        </div>
    </form>
</div>
@endsection